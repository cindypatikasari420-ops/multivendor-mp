<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShopOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Riwayat Pesanan Pelanggan
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validasi Filter Status
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:pending_payment,processing,shipped,delivered,cancelled',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Mengambil Semua Pesanan Pelanggan
        |--------------------------------------------------------------------------
        | Perbaikan:
        | Jangan membatasi hanya pesanan paid dan COD.
        | Pesanan online yang belum dibayar juga harus muncul.
        |--------------------------------------------------------------------------
        */

        $query = Order::with([
            'user',
            'shopOrders.shop',
            'shopOrders.items.product',
            'shopOrders.items.review',
        ])
            ->where('user_id', Auth::id());

        /*
        |--------------------------------------------------------------------------
        | Filter Status Pesanan
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['status'])) {

            $status = $validated['status'];

            $query->whereHas(
                'shopOrders',
                function ($q) use ($status) {

                    $q->where(
                        'status',
                        $status
                    );

                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Urutkan Pesanan Terbaru
        |--------------------------------------------------------------------------
        */

        $orders = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'orders.index',
            compact('orders')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Pesanan
    |--------------------------------------------------------------------------
    */

    public function show(Order $order)
    {
        /*
        |--------------------------------------------------------------------------
        | Keamanan Kepemilikan Pesanan
        |--------------------------------------------------------------------------
        */

        abort_if(
            (int) $order->user_id !== (int) Auth::id(),
            403,
            'Kamu tidak memiliki akses ke pesanan ini.'
        );

        /*
        |--------------------------------------------------------------------------
        | Memeriksa Status Pembayaran
        |--------------------------------------------------------------------------
        | Jika belum dibayar dan bukan COD,
        | arahkan pelanggan ke halaman pembayaran.
        |--------------------------------------------------------------------------
        */

        if (
            $order->payment_status === 'unpaid'
            && $order->payment_method !== 'cod'
        ) {

            return redirect()
                ->route('orders.pay', $order)
                ->with(
                    'error',
                    'Silakan selesaikan pembayaran terlebih dahulu.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Memuat Detail Pesanan
        |--------------------------------------------------------------------------
        */

        $order->load([
            'user',
            'shopOrders.shop',
            'shopOrders.items.product',
            'shopOrders.items.review',
        ]);

        return view(
            'orders.show',
            compact('order')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Konfirmasi Pesanan Diterima
    |--------------------------------------------------------------------------
    | Pelanggan mengonfirmasi bahwa barang sudah diterima.
    |--------------------------------------------------------------------------
    */

    public function receive(ShopOrder $shopOrder)
    {
        /*
        |--------------------------------------------------------------------------
        | Memeriksa Kepemilikan Pesanan
        |--------------------------------------------------------------------------
        */

        $shopOrder->loadMissing([
            'order',
            'shop',
        ]);

        abort_if(
            !$shopOrder->order
            || (int) $shopOrder->order->user_id !== (int) Auth::id(),
            403,
            'Kamu tidak memiliki akses ke pesanan ini.'
        );

        /*
        |--------------------------------------------------------------------------
        | Memeriksa Status Pengiriman
        |--------------------------------------------------------------------------
        */

        if ($shopOrder->status !== 'shipped') {

            return back()->with(
                'error',
                'Pesanan belum dikirim atau sudah diterima sebelumnya.'
            );
        }

        $shopName = $shopOrder->shop?->name ?? 'Seller';

        /*
        |--------------------------------------------------------------------------
        | Memproses Konfirmasi Penerimaan
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($shopOrder) {

            /*
            |--------------------------------------------------------------------------
            | Mengunci Pesanan Utama
            |--------------------------------------------------------------------------
            */

            $order = Order::whereKey(
                $shopOrder->order_id
            )
                ->lockForUpdate()
                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | Mengunci Pesanan Toko
            |--------------------------------------------------------------------------
            */

            $lockedShopOrder = ShopOrder::whereKey(
                $shopOrder->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | Memastikan Status Belum Berubah
            |--------------------------------------------------------------------------
            */

            abort_if(
                $lockedShopOrder->status !== 'shipped',
                409,
                'Status pesanan sudah berubah.'
            );

            /*
            |--------------------------------------------------------------------------
            | Memastikan Pembayaran Sudah Berhasil
            |--------------------------------------------------------------------------
            */

            abort_if(
                $order->payment_method !== 'cod'
                && $order->payment_status !== 'paid',
                403,
                'Pembayaran belum berhasil dikonfirmasi.'
            );

            /*
            |--------------------------------------------------------------------------
            | Mengubah Status Menjadi Delivered
            |--------------------------------------------------------------------------
            */

            $lockedShopOrder->update([
                'status' => 'delivered',
            ]);

            /*
            |--------------------------------------------------------------------------
            | Memeriksa Apakah Seluruh Toko Sudah Selesai
            |--------------------------------------------------------------------------
            */

            $allDelivered = !$order->shopOrders()
                ->where('status', '!=', 'delivered')
                ->exists();

            /*
            |--------------------------------------------------------------------------
            | Konfirmasi Pembayaran COD
            |--------------------------------------------------------------------------
            | COD baru dianggap lunas setelah seluruh toko
            | dalam pesanan utama selesai diterima.
            |--------------------------------------------------------------------------
            */

            if (
                $allDelivered
                && $order->payment_method === 'cod'
            ) {

                $order->update([
                    'payment_status' => 'paid',
                ]);
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Pesan Berhasil
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'status',
            'Pesanan dari toko '
                . $shopName
                . ' berhasil dikonfirmasi telah diterima. Silakan berikan ulasan produk.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Konfirmasi Seluruh Pesanan
    |--------------------------------------------------------------------------
    | Digunakan ketika satu invoice memiliki beberapa toko.
    |--------------------------------------------------------------------------
    */

    public function complete(Order $order)
    {
        /*
        |--------------------------------------------------------------------------
        | Keamanan Kepemilikan Pesanan
        |--------------------------------------------------------------------------
        */

        abort_if(
            (int) $order->user_id !== (int) Auth::id(),
            403,
            'Kamu tidak memiliki akses ke pesanan ini.'
        );

        /*
        |--------------------------------------------------------------------------
        | Memproses Seluruh Pesanan
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($order) {

            /*
            |--------------------------------------------------------------------------
            | Mengunci Pesanan Utama
            |--------------------------------------------------------------------------
            */

            $lockedOrder = Order::whereKey(
                $order->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | Memastikan Pembayaran Selesai
            |--------------------------------------------------------------------------
            */

            abort_if(
                $lockedOrder->payment_method !== 'cod'
                && $lockedOrder->payment_status !== 'paid',
                403,
                'Pembayaran belum berhasil dikonfirmasi.'
            );

            /*
            |--------------------------------------------------------------------------
            | Mengambil Seluruh Pesanan Toko
            |--------------------------------------------------------------------------
            */

            $shopOrders = $lockedOrder->shopOrders()
                ->lockForUpdate()
                ->get();

            abort_if(
                $shopOrders->isEmpty(),
                422,
                'Pesanan tidak memiliki detail produk.'
            );

            /*
            |--------------------------------------------------------------------------
            | Memastikan Semua Pesanan Sudah Dikirim
            |--------------------------------------------------------------------------
            */

            $invalidOrders = $shopOrders->contains(
                function ($item) {

                    return !in_array(
                        $item->status,
                        [
                            'shipped',
                            'delivered',
                        ],
                        true
                    );

                }
            );

            abort_if(
                $invalidOrders,
                422,
                'Masih ada pesanan yang belum dikirim.'
            );

            /*
            |--------------------------------------------------------------------------
            | Mengubah Seluruh Status Pesanan
            |--------------------------------------------------------------------------
            */

            $lockedOrder->shopOrders()
                ->where('status', 'shipped')
                ->update([
                    'status' => 'delivered',
                ]);

            /*
            |--------------------------------------------------------------------------
            | Menyelesaikan Pembayaran COD
            |--------------------------------------------------------------------------
            */

            if ($lockedOrder->payment_method === 'cod') {

                $lockedOrder->update([
                    'payment_status' => 'paid',
                ]);
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Pesan Berhasil
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'status',
            'Seluruh pesanan berhasil dikonfirmasi telah diterima. Terima kasih telah berbelanja di Foodora Market!'
        );
    }
}
