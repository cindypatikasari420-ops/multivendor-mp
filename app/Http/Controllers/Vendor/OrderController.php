<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\ShopOrder;
use App\Services\CommissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    private function getShop()
    {
        $shop = Auth::user()?->shop;
        abort_unless($shop, 403, 'Akun kamu belum memiliki toko.');

        return $shop;
    }

    public function index(Request $request)
    {
        $shop = $this->getShop();
        $tab = $request->string('status')->toString();
        $search = trim($request->string('search')->toString());

        $query = ShopOrder::with(['order.user', 'items.product'])
            ->where('shop_id', $shop->id);

        if ($tab === 'pending_payment') {
            $query->where('status', 'pending_payment')
                ->whereHas('order', function ($q) {
                    $q->where('payment_method', '!=', 'cod')
                        ->whereIn('payment_status', ['unpaid', 'pending', 'failed']);
                });
        } else {
            // Pesanan baru muncul untuk diproses/dikirim setelah pembayaran terverifikasi atau COD
            $query->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid')
                    ->orWhere('payment_method', 'cod');
            });

            if ($tab === 'processing') {
                $query->where('status', 'processing');
            } elseif ($tab === 'shipped') {
                $query->where('status', 'shipped');
            } elseif (in_array($tab, ['delivered', 'completed'], true)) {
                $query->whereIn('status', ['delivered', 'completed']);
            } elseif ($tab === 'cancelled') {
                $query->where('status', 'cancelled');
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('sub_invoice', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($o) use ($search) {
                        $o->where('invoice_number', 'like', "%{$search}%")
                            ->orWhere('recipient_name', 'like', "%{$search}%");
                    });
            });
        }

        $shopOrders = $query->latest()->paginate(10)->withQueryString();

        $couriers = Schema::hasTable('couriers')
            ? Courier::where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('vendor.orders.index', compact('shop', 'shopOrders', 'tab', 'couriers'));
    }

    public function show(ShopOrder $shopOrder)
    {
        $shop = $this->getShop();
        abort_if((int) $shopOrder->shop_id !== (int) $shop->id, 403);

        $shopOrder->load(['order.user', 'items.product', 'complaints']);

        $couriers = Schema::hasTable('couriers')
            ? Courier::where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('vendor.orders.show', compact('shop', 'shopOrder', 'couriers'));
    }

    public function ship(Request $request, ShopOrder $shopOrder)
    {
        $shop = $this->getShop();
        abort_if((int) $shopOrder->shop_id !== (int) $shop->id, 403);
        $data = $request->validate([
            'tracking_number' => 'required|string|max:100',
            'courier' => 'nullable|string|max:100',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($shop, $shopOrder, $data) {
            $parent = \App\Models\Order::whereKey($shopOrder->order_id)->lockForUpdate()->firstOrFail();
            $locked = ShopOrder::whereKey($shopOrder->id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $locked->shop_id === (int) $shop->id && (int) $locked->order_id === (int) $parent->id, 403);

            $codAllowed = $parent->isCod() && in_array($parent->payment_status, ['unpaid', 'pending', 'paid'], true);
            if ($parent->stock_restored_at || (!$parent->isPaid() && !$codAllowed)) {
                return back()->with('error', 'Pembayaran belum terverifikasi atau pesanan telah dibatalkan.');
            }
            if (!in_array($locked->status, ['processing', 'pending'], true)) {
                return back()->with('error', 'Status pesanan tidak memungkinkan pengiriman.');
            }
            $locked->update([
                'status' => 'shipped',
                'courier' => $data['courier'] ?? 'Kurir Toko',
                'tracking_number' => $data['tracking_number'],
            ]);
            return back()->with('status', 'Pesanan dikirim. Menunggu konfirmasi penerimaan pelanggan.');
        }, 3);
    }

    public function updateStatus(Request $request, ShopOrder $order)
    {
        $shop = $this->getShop();
        abort_if((int) $order->shop_id !== (int) $shop->id, 403);
        // Legacy endpoint: never permit the seller to complete, cancel or ship without tracking.
        return back()->with('error', 'Gunakan menu pengiriman dengan nomor resi. Penyelesaian pesanan dilakukan oleh pelanggan. Pembatalan perlu penanganan admin.');
    }
}
