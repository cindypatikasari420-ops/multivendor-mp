<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\ShopOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $isAdmin = $user->hasRole('admin');
        $isVendor = $user->hasRole('vendor');

        /*
        |--------------------------------------------------------------------------
        | Redirect Seller
        |--------------------------------------------------------------------------
        */

        if ($isVendor && !$isAdmin && $user->shop) {

            return redirect()
                ->route('vendor.products.index');
        }

        /*
        |--------------------------------------------------------------------------
        | Dashboard Administrator
        |--------------------------------------------------------------------------
        */

        if ($isAdmin) {

            $totalUsers = User::count();

            $totalShops = Shop::count();

            $totalProducts = Product::where(
                'is_active', true
            )->count();

            $totalOrders = Order::where(function ($query) {

                $query->where('payment_status', 'paid')
                      ->orWhere('payment_method', 'cod');

            })->count();

            $unreadSupport = Message::whereHas(
                'conversation',
                function ($query) {

                    $query->where('type', 'admin_support');
                }
            )
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->count();

            $recentTickets = Conversation::with([
                'user.roles',
                'latestMessage',
            ])
            ->where('type', 'admin_support')
            ->whereHas('messages')
            ->orderByDesc('last_message_at')
            ->take(5)
            ->get();

            return view('dashboard', compact(
                'user',
                'isAdmin',
                'isVendor',
                'totalUsers',
                'totalShops',
                'totalProducts',
                'totalOrders',
                'unreadSupport',
                'recentTickets'
            ));
        }

        /*
        |--------------------------------------------------------------------------
        | Dashboard Pelanggan
        |--------------------------------------------------------------------------
        */

        $validOrdersQuery = $user->orders()
            ->where(function ($query) {

                $query->where('payment_status', 'paid')
                      ->orWhere('payment_method', 'cod');
            });

        $myOrdersCount = (clone $validOrdersQuery)
            ->count();

        $validOrderIds = (clone $validOrdersQuery)
            ->select('orders.id');

        $activeDeliveries = ShopOrder::query()
            ->whereIn('order_id', $validOrderIds)
            ->whereIn('status', [
                'processing',
                'shipped',
            ])
            ->count();

        $myAddressesCount = $user->addresses()
            ->count();

        $recentOrders = (clone $validOrdersQuery)
            ->with('shopOrders')
            ->latest()
            ->take(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Kategori Asli dari Database
        |--------------------------------------------------------------------------
        */

        $categories = Category::orderBy('name')->get();

        /*
        |--------------------------------------------------------------------------
        | Produk Asli Seller
        |--------------------------------------------------------------------------
        */

        $products = $this->foodQuery()
            ->latest('created_at')
            ->orderByDesc('id')
            ->take(12)
            ->get();

        return view('dashboard', compact(
            'user',
            'isAdmin',
            'isVendor',
            'myOrdersCount',
            'activeDeliveries',
            'myAddressesCount',
            'recentOrders',
            'categories',
            'products'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Query Produk Seller Aktif
    |--------------------------------------------------------------------------
    */

    private function foodQuery()
    {
        return Product::with([
            'shop',
            'category',
            'variants',
            'reviews',
        ])
        ->where('is_active', true)

        ->whereHas('shop', function ($query) {

            $query->where('status', 'active');
        })

        ->whereHas('category');
    }

    /*
    |--------------------------------------------------------------------------
    | Pembaruan Katalog Otomatis
    |--------------------------------------------------------------------------
    */

    public function products(Request $request)
    {
        abort_if(
            Auth::user()->hasRole('admin'),
            403
        );

        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
        ]);

        $query = $this->foodQuery();

        $search = trim(
            $validated['search'] ?? ''
        );

        if ($search !== '') {

            $query->where(function ($subQuery) use ($search) {

                $subQuery->where(
                    'name',
                    'like',
                    "%{$search}%"
                )

                ->orWhere(
                    'description',
                    'like',
                    "%{$search}%"
                )

                ->orWhereHas('shop', function ($shopQuery) use ($search) {

                    $shopQuery->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );
                })

                ->orWhereHas('category', function ($categoryQuery) use ($search) {

                    $categoryQuery->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );
                });
            });
        }

        $category = $validated['category'] ?? null;

        if (
            !empty($category)
            && $category !== 'all'
            && $category !== 'semua'
        ) {

            $query->whereHas(
                'category',
                function ($subQuery) use ($category) {

                    $subQuery->where('slug', $category);
                }
            );
        }

        $products = $query
            ->latest('created_at')
            ->orderByDesc('id')
            ->take(12)
            ->get();

        return response()
            ->view(
                'partials.dashboard-products',
                compact('products')
            )
            ->header(
                'Cache-Control',
                'no-store, no-cache, must-revalidate, private'
            );
    }
}