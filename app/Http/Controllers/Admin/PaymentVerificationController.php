<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CheckoutController;
use App\Models\Order;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentVerificationController extends Controller
{
    public function verify(Request $request, Order $order, CheckoutController $checkout): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('admin'), 403);
        $order->refresh();
        if ($order->payment_method !== 'midtrans' || $order->stock_restored_at
            || !in_array($order->payment_status, ['unpaid', 'pending', 'failed'], true)) {
            return back()->with('payment_check_error', 'Pesanan ini tidak memenuhi syarat sinkronisasi. Periksa status dan riwayat transaksi.');
        }
        if ($order->shopOrders()->whereNotIn('status', ['pending_payment'])->exists()) {
            return back()->with('payment_check_error', 'Status paket tidak sesuai. Perlu pemeriksaan manual.');
        }
        $before = $order->payment_status;
        $result = $checkout->syncWithMidtransApi($order);
        $order->refresh();
        AdminActivityLogger::log('payment_status_checked', 'Pemeriksaan status pembayaran melalui API Midtrans', $order, [
            'before' => $before, 'after' => $order->payment_status, 'api_ok' => (bool) $result['ok'],
        ]);
        if (!$result['ok']) {
            return back()->with('payment_check_error', $result['message'] ?? 'Pemeriksaan pembayaran gagal.');
        }
        return back()->with('payment_check_message', 'Pemeriksaan selesai. Status tercatat: ' . $order->payment_status_label . '.');
    }
}