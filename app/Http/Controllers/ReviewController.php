<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Simpan Ulasan Produk
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, OrderItem $orderItem)
    {
        $orderItem->loadMissing([
            'shopOrder.order',
        ]);

        $shopOrder = $orderItem->shopOrder;
        $order = $shopOrder?->order;

        /*
        |--------------------------------------------------------------------------
        | Periksa Kepemilikan Pesanan
        |--------------------------------------------------------------------------
        */

        abort_if(
            !$order
            || (int) $order->user_id !== (int) Auth::id(),
            403,
            'Kamu tidak memiliki akses untuk mengulas produk ini.'
        );

        /*
        |--------------------------------------------------------------------------
        | Periksa Status Pesanan
        |--------------------------------------------------------------------------
        */

        if ($shopOrder->status !== 'delivered') {
            return back()->with(
                'error',
                'Kamu hanya dapat memberikan ulasan setelah pesanan diterima.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Periksa Status Pembayaran
        |--------------------------------------------------------------------------
        */

        if (
            $order->payment_method !== 'cod'
            && $order->payment_status !== 'paid'
        ) {
            return back()->with(
                'error',
                'Pembayaran belum berhasil dikonfirmasi.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Validasi Data
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'rating' => [
                'required',
                'integer',
                'between:1,5',
            ],

            'comment' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Simpan Ulasan
        |--------------------------------------------------------------------------
        */

        Review::updateOrCreate(
            [
                'order_item_id' => $orderItem->id,
            ],
            [
                'user_id' => Auth::id(),
                'product_id' => $orderItem->product_id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return back()->with(
            'status',
            'Terima kasih! Ulasan produk berhasil disimpan.'
        );
    }
}
