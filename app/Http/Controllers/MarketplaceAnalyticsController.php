<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MarketplaceAnalyticsController extends Controller
{
    public function admin(Request $request)
    {
        abort_unless($request->user()?->hasRole('admin'), 403);
        return $this->report($request, null);
    }

    public function seller(Request $request)
    {
        $shop = $request->user()?->shop;
        abort_unless($request->user()?->hasRole('vendor') && $shop, 403);
        return $this->report($request, (int) $shop->id);
    }

    private function report(Request $request, ?int $shopId)
    {
        $days = (int) $request->input('days', 7);
        if (!in_array($days, [7, 30, 90], true)) $days = 7;
        $today = Carbon::today('Asia/Jakarta');
        $first = $today->copy()->subDays($days - 1);
        $startUtc = $first->copy()->utc()->toDateTimeString();
        $endUtc = $today->copy()->addDay()->utc()->toDateTimeString();
        $isAdmin = $shopId === null;

        // The original application stores timestamps in UTC; display daily buckets in WIB.
        $dayExpression = 'DATE(DATE_ADD(shop_orders.created_at, INTERVAL 7 HOUR))';
        $sales = DB::table('shop_orders')->join('orders', 'orders.id', '=', 'shop_orders.order_id')
            ->where('orders.payment_status', 'paid')->where('orders.payment_method', '!=', 'cod')
            ->where('shop_orders.status', 'completed')
            ->where('shop_orders.created_at', '>=', $startUtc)->where('shop_orders.created_at', '<', $endUtc)
            ->when(!$isAdmin, fn ($q) => $q->where('shop_orders.shop_id', $shopId))
            ->selectRaw($dayExpression . ' as sale_day, COUNT(*) as order_count, SUM(shop_orders.subtotal) as gross')
            ->groupBy('sale_day')->get()->keyBy('sale_day');

        $visits = $isAdmin ? DB::table('marketplace_visit_daily')
            ->whereBetween('visit_date', [$first->toDateString(), $today->toDateString()])
            ->selectRaw('visit_date, COUNT(*) as sessions, SUM(page_views) as views')
            ->groupBy('visit_date')->get()->keyBy('visit_date') : collect();

        $rows = collect(range(0, $days - 1))->map(function ($i) use ($first, $sales, $visits) {
            $date = $first->copy()->addDays($i);
            $key = $date->toDateString();
            return ['label' => $date->format('d/m'), 'gross' => (float) ($sales->get($key)->gross ?? 0),
                'orders' => (int) ($sales->get($key)->order_count ?? 0),
                'views' => (int) ($visits->get($key)->views ?? 0),
                'sessions' => (int) ($visits->get($key)->sessions ?? 0)];
        });
        $uniqueSessions = $isAdmin ? (int) $rows->sum('sessions') : 0;
        return view('analytics.marketplace', compact('days', 'rows', 'isAdmin', 'uniqueSessions'));
    }
}