<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ShopSettingController extends Controller
{
    public function editPayment()
    {
        $shop = Auth::user()->shop;

        abort_if(!$shop, 403, 'Toko tidak ditemukan.');

        $enabledChannels = $shop->enabled_channels;

        $payoutAccounts = $shop->payout_accounts ?? [];

        return view('vendor.settings.payment', compact(
            'shop',
            'enabledChannels',
            'payoutAccounts'
        ));
    }

    public function updatePayment(Request $request)
    {
        $shop = Auth::user()->shop;

        abort_if(!$shop, 403, 'Toko tidak ditemukan.');

        /*
        |--------------------------------------------------------------------------
        | Validasi Metode Pembayaran
        |--------------------------------------------------------------------------
        */

        $rules = [
            'payment_channels' => [
                'required',
                'array',
                'min:1',
            ],

            'payment_channels.*' => [
                'required',
                'string',
                'distinct',
                Rule::in(Shop::ALL_PAYMENT_CHANNELS),
            ],

            'payout_accounts' => [
                'nullable',
                'array:dana,gopay,ovo,bca,bri,bni',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Validasi Rekening Pencairan Seller
        |--------------------------------------------------------------------------
        */

        foreach (Shop::PAYOUT_CHANNELS as $channel) {

            $isEwallet = in_array(
                $channel,
                ['dana', 'gopay', 'ovo'],
                true
            );

            $rules["payout_accounts.$channel"] = [
                'nullable',
                'array:account_name,account_number',
            ];

            $rules["payout_accounts.$channel.account_name"] = [
                "required_with:payout_accounts.$channel.account_number",
                'nullable',
                'string',
                'max:100',
            ];

            $rules["payout_accounts.$channel.account_number"] = [
                "required_with:payout_accounts.$channel.account_name",
                'nullable',
                'string',
                $isEwallet
                    ? 'regex:/^(08[0-9]{8,13}|628[0-9]{8,13})$/'
                    : 'regex:/^[0-9]{5,20}$/',
            ];
        }

        $validated = $request->validate($rules, [
            'payment_channels.required' =>
                'Pilih minimal satu metode pembayaran.',

            'payment_channels.min' =>
                'Pilih minimal satu metode pembayaran.',

            'payment_channels.*.in' =>
                'Metode pembayaran tidak tersedia.',

            'payment_channels.*.distinct' =>
                'Metode pembayaran tidak boleh duplikat.',

            'payout_accounts.*.account_name.required_with' =>
                'Nama pemilik akun wajib diisi.',

            'payout_accounts.*.account_number.required_with' =>
                'Nomor akun atau rekening wajib diisi.',

            'payout_accounts.*.account_number.regex' =>
                'Format nomor akun atau rekening tidak valid.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Menyiapkan Data Rekening
        |--------------------------------------------------------------------------
        */

        $payoutAccounts = [];

        foreach (Shop::PAYOUT_CHANNELS as $channel) {

            $account = $validated['payout_accounts'][$channel] ?? [];

            $accountName = trim(
                $account['account_name'] ?? ''
            );

            $accountNumber = trim(
                $account['account_number'] ?? ''
            );

            if ($accountName === '' || $accountNumber === '') {
                continue;
            }

            $payoutAccounts[$channel] = [
                'account_name'   => $accountName,
                'account_number' => $accountNumber,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Simpan Pengaturan Toko
        |--------------------------------------------------------------------------
        */

        $shop->update([
            'payment_channels' => array_values(
                $validated['payment_channels']
            ),

            'payout_accounts' => $payoutAccounts,
        ]);

        return redirect()
            ->route('vendor.payment-settings.edit')
            ->with(
                'status',
                'Pengaturan pembayaran dan rekening toko berhasil disimpan!'
            );
    }
}
