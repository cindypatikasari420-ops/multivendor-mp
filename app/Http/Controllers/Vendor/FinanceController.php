<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinanceController extends Controller
{
    public function earnings(Request $request)
    {
        $shop = $request->user()->shop;
        abort_unless($shop, 403);
        $settled = $shop->shopOrders()->whereNotNull('commission_settled_at');
        $gross = (clone $settled)->sum('subtotal');
        $commission = (clone $settled)->sum('commission_amount');
        $earnings = (clone $settled)->sum('seller_earnings');
        $rows = $settled->orderByDesc('commission_settled_at')->paginate(12);
        return view('vendor.earnings.index', compact('shop', 'gross', 'commission', 'earnings', 'rows'));
    }

    public function payouts(Request $request)
    {
        $shop = $request->user()->shop;
        abort_unless($shop, 403);
        $pending = (int) $shop->payoutRequests()->where('status', 'pending')->sum('amount');
        $available = max(0, (int) $shop->balance - $pending);
        $rows = $shop->payoutRequests()->latest()->paginate(12);
        $accounts = array_intersect_key($shop->payout_accounts ?? [], array_flip(Shop::PAYOUT_CHANNELS));
        return view('vendor.payouts.index', compact('shop', 'pending', 'available', 'rows', 'accounts'));
    }

    public function store(Request $request)
    {
        // Only for local workflow testing. No real funds are transferred.
        abort_unless(app()->environment('local'), 403);
        $shop = $request->user()->shop;
        abort_unless($shop, 403);
        $data = $request->validate([
            'amount' => 'required|integer|min:1|max:1000000000',
            'channel' => 'required|string|in:' . implode(',', Shop::PAYOUT_CHANNELS),
        ]);

        DB::transaction(function () use ($shop, $request, $data) {
            $locked = Shop::whereKey($shop->id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $locked->user_id === (int) $request->user()->id && $locked->is_active, 403);
            $account = ($locked->payout_accounts ?? [])[$data['channel']] ?? [];
            if (blank($account['account_name'] ?? null) || blank($account['account_number'] ?? null)) {
                throw ValidationException::withMessages(['channel' => 'Lengkapi rekening pencairan terlebih dahulu.']);
            }
            $pending = (int) $locked->payoutRequests()->where('status', 'pending')->sum('amount');
            $available = max(0, (int) $locked->balance - $pending);
            if ((int) $data['amount'] > $available) {
                throw ValidationException::withMessages(['amount' => 'Saldo yang dapat diajukan tidak mencukupi.']);
            }
            $locked->payoutRequests()->create([
                'user_id' => $request->user()->id,
                'amount' => (int) $data['amount'],
                'bank_name' => strtoupper($data['channel']),
                'account_number' => $account['account_number'],
                'account_name' => $account['account_name'],
                'status' => 'pending',
            ]);
        });
        return redirect()->route('vendor.payouts.index')->with('success', 'Pengajuan simulasi berhasil dikirim ke admin.');
    }
}