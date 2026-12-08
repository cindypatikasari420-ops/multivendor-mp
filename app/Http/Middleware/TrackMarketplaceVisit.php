<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackMarketplaceVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (!$request->isMethod('GET') || !$request->routeIs('home', 'products.show', 'shops.show')
            || $response->getStatusCode() !== 200
            || !str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            || !$request->hasSession() || $request->user()?->hasAnyRole(['admin', 'vendor'])) {
            return $response;
        }
        try {
            $token = $request->session()->get('marketplace_analytics_token');
            if (!$token) {
                $token = Str::random(48);
                $request->session()->put('marketplace_analytics_token', $token);
            }
            $date = now('Asia/Jakarta')->toDateString();
            $key = ['visit_date' => $date, 'visitor_hash' => hash('sha256', $date . ':' . $token)];
            DB::transaction(function () use ($key) {
                DB::table('marketplace_visit_daily')->insertOrIgnore($key + ['page_views' => 0]);
                DB::table('marketplace_visit_daily')->where($key)->increment('page_views');
            }, 3);
        } catch (\Throwable $exception) {
            report($exception);
        }
        return $response;
    }
}