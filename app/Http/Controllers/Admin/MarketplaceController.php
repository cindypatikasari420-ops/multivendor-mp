<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\ShopOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MarketplaceController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->user()?->hasRole('admin'),
            403
        );
    }

    public function users(Request $request)
    {
        $this->authorizeAdmin();

        $search = trim($request->input('search', ''));

        $rows = User::with('roles')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $section = 'users';
        $title = 'Kelola Pengguna';
        $description = 'Pantau akun pelanggan, seller, dan administrator.';

        return view('admin.marketplace.index', compact(
            'rows', 'section', 'title', 'description'
        ));
    }

    public function products(Request $request)
    {
        $this->authorizeAdmin();

        $search = trim($request->input('search', ''));

        $rows = Product::with(['shop', 'category'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhereHas('shop', function ($shop) use ($search) {
                          $shop->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $section = 'products';
        $title = 'Kelola Produk';
        $description = 'Pantau seluruh produk asli dari seller Foodora Market.';

        return view('admin.marketplace.index', compact(
            'rows', 'section', 'title', 'description'
        ));
    }

    public function toggleProduct(Product $product)
    {
        $this->authorizeAdmin();

        $product->update([
            'is_active' => !$product->is_active,
        ]);

        return back()->with(
            'success',
            'Status produk berhasil diperbarui.'
        );
    }

    public function categories(Request $request)
    {
        $this->authorizeAdmin();

        $search = trim($request->input('search', ''));

        $rows = Category::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $section = 'categories';
        $title = 'Kelola Kategori';
        $description = 'Kelola kategori makanan dan minuman.';

        return view('admin.marketplace.index', compact(
            'rows', 'section', 'title', 'description'
        ));
    }

    public function storeCategory(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        $slug = Str::slug($data['name']);

        $request->merge(['slug' => $slug]);

        $request->validate([
            'slug' => 'required|unique:categories,slug',
        ]);

        $category = new Category();
        $category->name = $data['name'];
        $category->slug = $slug;
        $category->save();

        return back()->with(
            'success',
            'Kategori berhasil ditambahkan.'
        );
    }

    public function updateCategory(
        Request $request,
        Category $category
    ) {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->ignore($category->id),
            ],
        ]);

        // Slug lama dipertahankan agar tautan tidak rusak.
        $category->name = $data['name'];
        $category->save();

        return back()->with(
            'success',
            'Kategori berhasil diperbarui.'
        );
    }

    public function orders(Request $request)
    {
        return $this->orderList(
            $request,
            'orders',
            'Kelola Pesanan',
            'Pantau seluruh pesanan pelanggan.'
        );
    }

    public function payments(Request $request)
    {
        return $this->orderList(
            $request,
            'payments',
            'Kelola Pembayaran',
            'Pantau pembayaran online dan COD.'
        );
    }

    private function orderList(
        Request $request,
        string $section,
        string $title,
        string $description
    ) {
        $this->authorizeAdmin();

        $search = trim($request->input('search', ''));

        $rows = Order::with([
                'user',
                'shopOrders.shop',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($user) use ($search) {
                          $user->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->when(
                in_array($request->status, ['paid', 'unpaid'], true),
                fn ($query) => $query->where(
                    'payment_status',
                    $request->status
                )
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.marketplace.index', compact(
            'rows', 'section', 'title', 'description'
        ));
    }

    public function showOrder(Order $order)
    {
        $this->authorizeAdmin();

        $order->load([
            'user',
            'shopOrders.shop',
            'shopOrders.items.product',
        ]);

        return view(
            'admin.marketplace.order',
            compact('order')
        );
    }

    public function shipments(Request $request)
    {
        $this->authorizeAdmin();

        $rows = ShopOrder::with(['order.user', 'shop'])
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                      ->orWhere('payment_method', 'cod');
            })
            ->when(
                in_array($request->status, [
                    'processing',
                    'shipped',
                    'completed',
                    'cancelled',
                ], true),
                fn ($query) => $query->where(
                    'status',
                    $request->status
                )
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $section = 'shipments';
        $title = 'Pantau Pengiriman';
        $description = 'Pantau proses pengemasan dan pengiriman pesanan.';

        return view('admin.marketplace.index', compact(
            'rows', 'section', 'title', 'description'
        ));
    }

    public function reports()
    {
        $this->authorizeAdmin();

        $paidOrders = Order::where('payment_status', 'paid');

        $stats = [
            'Total Pesanan' => Order::count(),
            'Pembayaran Lunas' => (clone $paidOrders)->count(),
            'Belum Dibayar' => Order::where(
                'payment_status',
                'unpaid'
            )->count(),
            'Nilai Transaksi Lunas' => 'Rp' . number_format(
                (clone $paidOrders)->sum('grand_total'),
                0, ',', '.'
            ),
            'Pesanan Seller Selesai' => ShopOrder::where(
                'status',
                'completed'
            )->count(),
        ];

        $rows = (clone $paidOrders)
            ->with(['user', 'shopOrders.shop'])
            ->latest()
            ->paginate(15);

        $section = 'reports';
        $title = 'Laporan Transaksi';
        $description = 'Rekap nilai transaksi marketplace yang telah dibayar.';

        return view('admin.marketplace.index', compact(
            'rows', 'section', 'title', 'description', 'stats'
        ));
    }

    public function settings()
    {
        $this->authorizeAdmin();

        $section = 'settings';
        $title = 'Pengaturan Marketplace';
        $description = 'Informasi konfigurasi sistem Foodora Market.';

        $stats = [
            'Nama Aplikasi' => config('app.name'),
            'Lingkungan' => app()->environment(),
            'Midtrans' => config('services.midtrans.server_key')
                ? 'Server Key tersedia'
                : 'Belum dikonfigurasi',
            'Mode Pembayaran' => config('services.midtrans.is_production')
                ? 'Production'
                : 'Sandbox',
            'Ongkir Saat Ini' => 'Rp15.000 per toko',
        ];

        return view('admin.marketplace.index', compact(
            'section', 'title', 'description', 'stats'
        ));
    }
}