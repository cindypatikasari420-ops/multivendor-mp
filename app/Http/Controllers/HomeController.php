<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const FOOD_CATEGORIES = [
        'makanan-manis',
        'makanan-asin',
        'makanan-pedas',
        'makanan-berat',
        'camilan-snack',
        'minuman',
        'roti-pastry',
        'frozen-food',
        'makanan-sehat',
    ];

    /*
    |--------------------------------------------------------------------------
    | Halaman Utama Foodora Market
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $categories = Category::whereIn(
            'slug',
            self::FOOD_CATEGORIES
        )
            ->withCount([
                'products' => function ($query) {
                    $query->where('is_active', true)
                        ->whereHas('shop', function ($shopQuery) {
                            $shopQuery->where('status', 'active');
                        });
                },
            ])
            ->get()
            ->sortBy(function ($category) {
                return array_search(
                    $category->slug,
                    self::FOOD_CATEGORIES,
                    true
                );
            })
            ->values();

        $query = Product::with([
            'shop',
            'category',
            'variants',
            'reviews',
            'additionalImages',
        ])
            ->where('is_active', true)
            ->whereHas('shop', function ($shopQuery) {
                $shopQuery->where('status', 'active');
            })
            ->whereHas('category', function ($categoryQuery) {
                $categoryQuery->whereIn(
                    'slug',
                    self::FOOD_CATEGORIES
                );
            });

        /*
        |--------------------------------------------------------------------------
        | Pencarian Produk
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = trim(
                $request->string('search')->toString()
            );

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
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

        /*
        |--------------------------------------------------------------------------
        | Filter Kategori
        |--------------------------------------------------------------------------
        */

        $category = $request
            ->string('category')
            ->toString();

        if (
            $category !== ''
            && $category !== 'all'
            && $category !== 'semua'
        ) {
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Toko
        |--------------------------------------------------------------------------
        */

        if ($request->filled('shop')) {

            $shop = $request
                ->string('shop')
                ->toString();

            $query->whereHas('shop', function ($q) use ($shop) {
                $q->where('slug', $shop);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Produk Terbaru
        |--------------------------------------------------------------------------
        */

        $products = $query
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('welcome', compact(
            'categories',
            'products'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Produk
    |--------------------------------------------------------------------------
    */

    public function show(Product $product): View
    {
        abort_unless(
            $product->is_active,
            404,
            'Produk tidak tersedia.'
        );

        $product->load([
            'shop',
            'category',
            'variants',
            'reviews.user',
            'additionalImages',
        ]);

        abort_unless(
            $product->shop
            && $product->shop->status === 'active',
            404,
            'Toko belum aktif atau belum disetujui admin.'
        );

        return view(
            'products.show',
            compact('product')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Halaman Toko Seller
    |--------------------------------------------------------------------------
    */

    public function shop(Shop $shop)
    {
        abort_unless(
            $shop->status === 'active',
            404,
            'Toko tidak tersedia.'
        );

        return redirect()->route('home', [
            'shop' => $shop->slug,
        ]);
    }
}
