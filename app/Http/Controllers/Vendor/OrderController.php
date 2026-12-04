<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\ShopOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $shop = Auth::user()->shop;

        $shopOrders = ShopOrder::with(['order.user', 'items.product'])
            ->where('shop_id', $shop->id)
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid')
                  ->orWhere('payment_method', 'cod');
            })
            ->latest()
            ->paginate(10);

        return view('vendor.orders.index', compact('shop', 'shopOrders'));
    }

    public function ship(Request $request, ShopOrder $shopOrder)
    {
        $shop = Auth::user()->shop;
        abort_if($shopOrder->shop_id !== $shop->id, 403);

        $request->validate([
            'tracking_number' => 'required|string|max:255',
            'courier'         => 'nullable|string|max:100',
        ]);

        $shopOrder->update([
            'status'          => 'shipped',
            'courier'         => $request->input('courier', 'Kurir Toko'),
            'tracking_number' => $request->tracking_number,
        ]);

        return back()->with('status', 'Pesanan berhasil dikirim dan nomor resi telah diperbarui!');
    }

    public function updateStatus(Request $request, ShopOrder $order)
    {
        $shop = Auth::user()->shop;
        abort_if($order->shop_id !== $shop->id, 403);

        $request->validate([
            'status' => 'required|string|in:pending,processing,shipped,completed,cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return back()->with('status', 'Status pesanan berhasil diperbarui!');
    }
}