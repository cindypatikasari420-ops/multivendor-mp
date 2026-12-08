<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\ShopOrder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $shop = Auth::user()?->shop;

        abort_unless($shop, 403, 'Akun kamu belum memiliki toko.');

        $totalProducts = $shop->products()->count();

        $totalStock = (int) $shop->products()->sum('stock');

        $safeStockCount = $shop->products()
            ->where('stock', '>', 0)
            ->whereColumn('stock', '>', 'min_stock')
            ->count();

        $verifiedOrdersQuery = ShopOrder::with(['order.user', 'items'])
            ->where('shop_id', $shop->id)
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid')
                    ->orWhere('payment_method', 'cod');
            });

        $incomingOrdersCount = (clone $verifiedOrdersQuery)->count();

        $totalRevenue = (int) (clone $verifiedOrdersQuery)
            ->where('status', '!=', 'cancelled')
            ->sum('subtotal');

        $shopRating = round((float) ($shop->reviews()->avg('rating') ?? 0), 1);
        $totalReviews = $shop->reviews()->count();

        // Panel Perlu Perhatian
        $lowStockCount = Schema::hasColumn('products', 'min_stock')
            ? $shop->products()->where('stock', '>', 0)->whereColumn('stock', '<=', 'min_stock')->count()
            : $shop->products()->where('stock', '>', 0)->where('stock', '<=', 5)->count();

        $outOfStockCount = $shop->products()->where('stock', '<=', 0)->count();

        $toShipCount = (clone $verifiedOrdersQuery)
            ->where('status', 'processing')
            ->count();

        // Pendapatan & Komisi Bulan Ini
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $monthOrders = ShopOrder::where('shop_id', $shop->id)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->where('status', '!=', 'cancelled')
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid')
                    ->orWhere('payment_method', 'cod');
            });

        $monthGrossSales = (int) (clone $monthOrders)->sum('subtotal');
        $monthCommission = Schema::hasColumn('shop_orders', 'commission_amount')
            ? (int) (clone $monthOrders)->sum('commission_amount')
            : 0;
        $monthNetIncome = max(0, $monthGrossSales - $monthCommission);

        $recentOrders = (clone $verifiedOrdersQuery)
            ->latest()
            ->take(8)
            ->get();

        return view('vendor.dashboard', compact(
            'shop',
            'totalProducts', 'totalStock', 'safeStockCount',
            'incomingOrdersCount',
            'totalRevenue',
            'shopRating',
            'totalReviews',
            'lowStockCount',
            'outOfStockCount',
            'toShipCount',
            'monthGrossSales',
            'monthCommission',
            'monthNetIncome',
            'recentOrders'
        ));
    }
}
