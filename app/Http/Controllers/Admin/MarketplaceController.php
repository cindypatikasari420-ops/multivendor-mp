<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Category;
use App\Models\Courier;
use App\Models\MarketplaceSetting;
use App\Models\Order;
use App\Models\PaymentWebhookLog;
use App\Models\Product;
use App\Models\Shop;
use App\Models\ShopOrder;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MarketplaceController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->hasRole('admin'), 403);
    }

    /*
    |--------------------------------------------------------------------------
    | PENCARIAN GLOBAL ADMIN
    |--------------------------------------------------------------------------
    */

    public function globalSearch(Request $request)
    {
        $this->authorizeAdmin();

        $q = trim((string) $request->input('q', ''));

        $users = collect();
        $shops = collect();
        $products = collect();
        $orders = collect();

        if ($q !== '') {
            $users = User::with('roles')
                ->where(fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))
                ->take(8)->get();

            $shops = Shop::with('user')
                ->where(fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('city', 'like', "%{$q}%"))
                ->take(8)->get();

            $products = Product::with(['shop', 'category'])
                ->where('name', 'like', "%{$q}%")
                ->take(8)->get();

            $orders = Order::with('user')
                ->where(fn ($query) => $query->where('invoice_number', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")))
                ->take(8)->get();
        }

        return view('admin.search', compact('q', 'users', 'shops', 'products', 'orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | PENGGUNA & SELLER
    |--------------------------------------------------------------------------
    */

    public function users(Request $request)
    {
        $this->authorizeAdmin();

        $search = trim((string) $request->input('search', ''));
        $roleFilter = (string) $request->input('role', '');
        $statusFilter = (string) $request->input('status', '');

        $rows = User::with(['roles', 'shop'])
            ->withCount('orders')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($roleFilter, ['customer', 'vendor', 'admin'], true), function ($query) use ($roleFilter) {
                $query->whereHas('roles', fn ($r) => $r->where('name', $roleFilter));
            })
            ->when($statusFilter === 'active', fn ($q) => $q->where('is_blocked', false))
            ->when($statusFilter === 'blocked', fn ($q) => $q->where('is_blocked', true))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $detailUser = null;
        if ($request->filled('detail')) {
            $detailUser = User::with(['roles', 'shop', 'addresses'])
                ->withCount('orders')
                ->find($request->integer('detail'));
        }

        return view('admin.users.index', compact('rows', 'detailUser'));
    }

    public function toggleUserBlock(User $user)
    {
        $this->authorizeAdmin();

        if ((int) $user->id === (int) Auth::id()) {
            return back()->with('error', 'Anda tidak dapat memblokir akun Anda sendiri.');
        }

        $nextBlocked = !$user->is_blocked;
        $user->update([
            'is_blocked' => $nextBlocked,
            'blocked_at' => $nextBlocked ? now() : null,
        ]);

        AdminActivityLogger::log(
            $nextBlocked ? 'user_blocked' : 'user_unblocked',
            ($nextBlocked ? 'Memblokir akun ' : 'Membuka blokir akun ') . "{$user->name} ({$user->email})",
            $user
        );

        return back()->with(
            'success',
            $nextBlocked ? "Akun {$user->name} berhasil diblokir." : "Blokir akun {$user->name} berhasil dibuka."
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUK
    |--------------------------------------------------------------------------
    */

    public function products(Request $request)
    {
        $this->authorizeAdmin();

        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $rows = Product::with(['shop', 'category'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('shop', fn ($shop) => $shop->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', compact('rows'));
    }

    public function toggleProduct(Product $product)
    {
        $this->authorizeAdmin();

        $nextState = !$product->is_active;
        $product->update(['is_active' => $nextState]);

        AdminActivityLogger::log(
            'product_status_toggled',
            ($nextState ? 'Mengaktifkan produk ' : 'Menonaktifkan produk ') . $product->name,
            $product
        );

        return back()->with('success', 'Status produk berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | KATEGORI
    |--------------------------------------------------------------------------
    */

    public function categories(Request $request)
    {
        $this->authorizeAdmin();

        $search = trim((string) $request->input('search', ''));
        $filter = (string) $request->input('status', '');

        $rows = Category::query()
            ->withCount('products')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when($filter === 'has_products', fn ($q) => $q->has('products'))
            ->when($filter === 'empty', fn ($q) => $q->doesntHave('products'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.categories.index', compact('rows'));
    }

    public function storeCategory(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'icon_file' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:1024',
            'commission_rate' => 'nullable|numeric|min:0|max:50',
        ]);

        $slug = Str::slug($data['name']);
        $request->merge(['slug' => $slug]);
        $request->validate(['slug' => 'required|unique:categories,slug']);

        $iconPath = null;
        if ($request->hasFile('icon_file')) {
            $iconPath = $request->file('icon_file')->store('categories', 'public');
        }

        $category = Category::create([
            'name' => $data['name'],
            'slug' => $slug,
            'icon_path' => $iconPath,
            'commission_rate' => $data['commission_rate'] ?? null,
        ]);

        AdminActivityLogger::log('category_created', "Menambahkan kategori {$category->name}", $category);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'icon_file' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:1024',
        ]);

        $updateData = ['name' => $data['name']];
        if ($request->hasFile('icon_file')) {
            $updateData['icon_path'] = $request->file('icon_file')->store('categories', 'public');
        }

        $category->update($updateData);

        AdminActivityLogger::log('category_updated', "Memperbarui kategori {$category->name}", $category);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | PESANAN & PEMBAYARAN (TAB TRANSAKSI + TAB PAYMENT GATEWAY)
    |--------------------------------------------------------------------------
    */

    public function orders(Request $request)
    {
        return $this->ordersAndPayments($request);
    }

    public function payments(Request $request)
    {
        $request->merge(['tab' => $request->input('tab', 'gateway')]);

        return $this->ordersAndPayments($request);
    }

    private function ordersAndPayments(Request $request)
    {
        $this->authorizeAdmin();

        $tab = $request->input('tab', 'transactions');
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $rows = Order::with(['user', 'shopOrders.shop'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['paid', 'unpaid', 'pending', 'expired', 'cancelled', 'refunded'], true), function ($query) use ($status) {
                $query->where('payment_status', $status);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $totalTransactionsValue = (int) Order::where('payment_status', 'paid')->sum('grand_total');
        $platformCommissionTotal = Schema::hasColumn('shop_orders', 'commission_amount')
            ? (int) ShopOrder::whereNotNull('commission_settled_at')->sum('commission_amount')
            : 0;
        $waitingPaymentCount = Order::where('payment_method', '!=', 'cod')
            ->whereIn('payment_status', ['unpaid', 'pending'])
            ->count();

        $rawServerKey = (string) config('services.midtrans.server_key', '');
        $maskedServerKey = $rawServerKey !== ''
            ? substr($rawServerKey, 0, 10) . str_repeat('*', max(6, strlen($rawServerKey) - 14)) . substr($rawServerKey, -4)
            : 'Belum dikonfigurasi';

        $enabledPaymentMethods = json_decode(
            (string) MarketplaceSetting::getValue('midtrans_enabled_methods', json_encode(['bca', 'gopay', 'dana', 'qris', 'credit_card'])),
            true
        ) ?: [];

        $webhookLogs = Schema::hasTable('payment_webhook_logs')
            ? PaymentWebhookLog::when($search !== '' && $tab === 'gateway', fn ($q) => $q->where('invoice_number', 'like', "%{$search}%"))
                ->when($status !== '' && $tab === 'gateway', fn ($q) => $q->where('transaction_status', $status))
                ->latest()
                ->paginate(10, ['*'], 'log_page')
                ->withQueryString()
            : collect();

        return view('admin.orders.index', compact(
            'tab',
            'rows',
            'totalTransactionsValue',
            'platformCommissionTotal',
            'waitingPaymentCount',
            'maskedServerKey',
            'enabledPaymentMethods',
            'webhookLogs'
        ));
    }

    public function updateGatewaySettings(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'enabled_methods' => ['required', 'array', 'min:1'],
            'enabled_methods.*' => ['string', 'in:bca,bri,bni,gopay,dana,ovo,qris,credit_card,cod'],
        ]);

        MarketplaceSetting::setValue('midtrans_enabled_methods', array_values($validated['enabled_methods']));

        AdminActivityLogger::log(
            'gateway_settings_updated',
            'Memperbarui metode aktif payment gateway Midtrans',
            null,
            ['enabled_methods' => $validated['enabled_methods']]
        );

        return back()->with('success', 'Pengaturan metode pembayaran gateway berhasil disimpan.');
    }

    public function showOrder(Order $order)
    {
        $this->authorizeAdmin();

        $order->load([
            'user',
            'shopOrders.shop',
            'shopOrders.items.product',
        ]);

        return view('admin.marketplace.order', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | PENGIRIMAN
    |--------------------------------------------------------------------------
    */

    public function shipments(Request $request)
    {
        $this->authorizeAdmin();

        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $rows = ShopOrder::with(['order.user', 'shop'])
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->orWhere('payment_method', 'cod');
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tracking_number', 'like', "%{$search}%")
                        ->orWhere('sub_invoice', 'like', "%{$search}%")
                        ->orWhereHas('order', fn ($o) => $o->where('invoice_number', 'like', "%{$search}%"))
                        ->orWhereHas('shop', fn ($s) => $s->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(
                in_array($status, ['processing', 'shipped', 'delivered', 'completed', 'cancelled'], true),
                function ($query) use ($status) {
                    if (in_array($status, ['delivered', 'completed'], true)) {
                        $query->whereIn('status', ['delivered', 'completed']);
                    } else {
                        $query->where('status', $status);
                    }
                }
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $couriers = Schema::hasTable('couriers')
            ? Courier::orderBy('name')->get()
            : collect();

        return view('admin.shipments.index', compact('rows', 'couriers'));
    }

    public function toggleCourier(Courier $courier)
    {
        $this->authorizeAdmin();

        $courier->update(['is_active' => !$courier->is_active]);

        AdminActivityLogger::log(
            'courier_toggled',
            ($courier->is_active ? 'Mengaktifkan kurir ' : 'Menonaktifkan kurir ') . $courier->name,
            $courier
        );

        return back()->with('success', "Status kurir {$courier->name} diperbarui.");
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN & PENGATURAN
    |--------------------------------------------------------------------------
    */

    public function reports(Request $request)
    {
        $this->authorizeAdmin();

        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $paidOrders = Order::where('payment_status', 'paid');

        $summary = [
            'total_orders' => Order::count(),
            'paid_orders' => (clone $paidOrders)->count(),
            'gross_sales' => (int) (clone $paidOrders)->sum('grand_total'),
            'total_commission' => Schema::hasColumn('shop_orders', 'commission_amount')
                ? (int) ShopOrder::whereNotNull('commission_settled_at')->sum('commission_amount')
                : 0,
        ];

        $topShops = Shop::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('city', 'like', "%{$search}%"))
            ->when($status === 'active', fn ($q) => $q->where('status', 'active')->whereNull('suspended_at'))
            ->when($status === 'pending', fn ($q) => $q->where('status', 'pending'))
            ->withCount([
                'shopOrders as completed_orders_count' => fn ($q) => $q->whereIn('status', ['delivered', 'completed']),
            ])
            ->withSum([
                'shopOrders as total_sales' => fn ($q) => $q->whereIn('status', ['delivered', 'completed']),
            ], 'subtotal')
            ->orderByDesc('total_sales')
            ->paginate(10)
            ->withQueryString();

        $activityLogs = Schema::hasTable('admin_activity_logs')
            ? AdminActivityLog::with('admin')->latest('created_at')->take(12)->get()
            : collect();

        $settings = [
            'marketplace_name' => MarketplaceSetting::getValue('marketplace_name', config('app.name', 'Foodora Market')),
            'support_email' => MarketplaceSetting::getValue('support_email', 'support@foodoramarket.id'),
            'maintenance_mode' => MarketplaceSetting::getValue('maintenance_mode', '0'),
        ];

        return view('admin.reports.index', compact('summary', 'topShops', 'activityLogs', 'settings'));
    }

    public function settings()
    {
        return redirect()->route('admin.reports.index', ['tab' => 'settings']);
    }

    public function updateSettings(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'marketplace_name' => ['required', 'string', 'max:100'],
            'support_email' => ['required', 'email', 'max:150'],
            'maintenance_mode' => ['nullable', 'boolean'],
        ]);

        MarketplaceSetting::setValue('marketplace_name', $validated['marketplace_name']);
        MarketplaceSetting::setValue('support_email', $validated['support_email']);
        MarketplaceSetting::setValue('maintenance_mode', $request->boolean('maintenance_mode') ? '1' : '0');

        AdminActivityLogger::log(
            'marketplace_settings_updated',
            'Memperbarui pengaturan umum marketplace',
            null,
            $validated
        );

        return back()->with('success', 'Pengaturan umum marketplace berhasil disimpan.');
    }
}
