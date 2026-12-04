<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Daftar Toko Seller
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        abort_unless(
            Auth::user()?->hasRole('admin'),
            403
        );

        $query = Shop::with('user')
            ->withCount('products');

        /*
        |--------------------------------------------------------------------------
        | Pencarian Toko
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = trim(
                $request->string('search')->toString()
            );

            $query->where(function ($q) use ($search) {

                $q->where(
                    'name',
                    'like',
                    "%{$search}%"
                )
                    ->orWhere(
                        'city',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhereHas(
                        'user',
                        function ($userQuery) use ($search) {

                            $userQuery->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )
                                ->orWhere(
                                    'email',
                                    'like',
                                    "%{$search}%"
                                );
                        }
                    );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Status
        |--------------------------------------------------------------------------
        */

        $status = $request
            ->string('status')
            ->toString();

        if ($status === 'active') {

            $query->where('status', 'active')
                ->whereNull('suspended_at');

        } elseif ($status === 'pending') {

            $query->where('status', 'pending')
                ->whereNull('suspended_at');

        } elseif ($status === 'suspended') {

            $query->whereNotNull('suspended_at');
        }

        /*
        |--------------------------------------------------------------------------
        | Statistik Toko
        |--------------------------------------------------------------------------
        */

        $totalShops = Shop::count();

        $pendingShops = Shop::where(
            'status',
            'pending'
        )
            ->whereNull('suspended_at')
            ->count();

        $activeShops = Shop::where(
            'status',
            'active'
        )
            ->whereNull('suspended_at')
            ->count();

        $suspendedShops = Shop::whereNotNull(
            'suspended_at'
        )->count();

        /*
        |--------------------------------------------------------------------------
        | Daftar Toko
        |--------------------------------------------------------------------------
        */

        $shops = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.shops.index', compact(
            'shops',
            'totalShops',
            'pendingShops',
            'activeShops',
            'suspendedShops'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Aktifkan Kembali Toko
    |--------------------------------------------------------------------------
    */

    public function approve(Shop $shop)
    {
        abort_unless(
            Auth::user()?->hasRole('admin'),
            403
        );

        $shop->loadMissing('user');

        if (
            !$shop->user
            || !$shop->user->hasRole('vendor')
            || !$shop->user->hasVerifiedEmail()
        ) {

            return back()->with(
                'error',
                'Seller harus melakukan verifikasi email terlebih dahulu.'
            );
        }

        if (blank($shop->name) || blank($shop->city)) {

            return back()->with(
                'error',
                'Informasi toko belum lengkap.'
            );
        }

        $shop->status = 'active';

        $shop->suspended_at = null;

        $shop->save();

        return back()->with(
            'success',
            'Toko ' . $shop->name .
            ' berhasil diaktifkan kembali.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Nonaktifkan Toko Seller
    |--------------------------------------------------------------------------
    */

    public function deactivate(Shop $shop)
    {
        abort_unless(
            Auth::user()?->hasRole('admin'),
            403
        );

        $shop->status = 'pending';

        $shop->suspended_at = now();

        $shop->save();

        return back()->with(
            'success',
            'Toko ' . $shop->name .
            ' berhasil dinonaktifkan oleh administrator.'
        );
    }
}