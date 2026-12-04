@php
    $user = auth()->user();

    $isAdmin = $user->hasRole('admin');
    $isVendor = $user->hasRole('vendor');
    $isCustomer = !$isAdmin && !$isVendor;
@endphp

<x-app-layout>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-9">

        <!-- Banner Dashboard -->
        <section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-navy-900 to-navy-700 rounded-[30px] text-white p-7 md:p-12">

            <div class="absolute -right-20 -top-24 w-96 h-96 rounded-full border border-white/10"></div>
            <div class="absolute -right-10 -top-14 w-72 h-72 rounded-full border border-white/10"></div>
            <div class="absolute right-12 -bottom-48 w-96 h-96 rounded-full bg-white/5"></div>

            <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">

                <div class="max-w-2xl">

                    <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 rounded-full px-4 py-2 text-[10px] font-bold tracking-widest uppercase">

                        <span class="w-2 h-2 bg-white rounded-full"></span>

                        {{ $isAdmin ? 'Administrator Panel' : 'Your Daily Food Destination' }}

                    </div>

                    <p class="mt-6 text-sm text-navy-200">
                        Halo, {{ $user->name }}!
                    </p>

                    <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight leading-tight mt-2">

                        {{ $isAdmin ? 'Kelola Foodora Market.' : 'Sudah makan hari ini?' }}

                    </h1>

                    <p class="mt-4 text-sm md:text-base text-navy-200 leading-relaxed max-w-xl">

                        @if ($isAdmin)

                            Kelola aktivitas marketplace, pantau transaksi,
                            dan bantu pengguna Foodora Market.

                        @else

                            Temukan makanan lezat, camilan favorit,
                            dan minuman menyegarkan dari berbagai dapur kuliner lokal.

                        @endif

                    </p>

                    <div class="flex flex-wrap gap-3 mt-7">

                        @if ($isAdmin)

                            <a href="{{ route('admin.chats.index') }}"
                               class="inline-flex items-center gap-2 bg-white text-navy-900 px-5 py-3.5 rounded-xl text-xs font-extrabold hover:bg-navy-100 transition">

                                Bantuan Pengguna

                                @if (($unreadSupport ?? 0) > 0)

                                    <span class="bg-navy-900 text-white rounded-full px-2 py-0.5">
                                        {{ $unreadSupport }}
                                    </span>

                                @endif

                            </a>

                        @else

                            <a href="#katalog-makanan"
                               class="inline-flex items-center gap-3 bg-white text-navy-900 px-5 py-3.5 rounded-xl text-xs font-extrabold hover:bg-navy-100 transition">

                                Jelajahi Menu

                                <span>→</span>

                            </a>

                            <a href="{{ route('chats.index') }}"
                               class="inline-flex items-center gap-2 border border-white/25 text-white px-5 py-3.5 rounded-xl text-xs font-bold hover:bg-white/10 transition">

                                Pesan & Bantuan

                            </a>

                        @endif

                    </div>

                </div>

                <div class="hidden md:flex relative w-44 h-44 lg:w-56 lg:h-56 rounded-full bg-white/5 border border-white/10 items-center justify-center shrink-0">

                    <div class="w-32 h-32 lg:w-44 lg:h-44 rounded-full border border-white/20 flex items-center justify-center">

                        @if ($isAdmin)

                            <svg class="w-20 h-20 text-white/80"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-width="1.2"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 2l9 4v6c0 5-9 10-9 10S3 17 3 12V6l9-4z M8 12l3 3 5-6"/>

                            </svg>

                        @else

                            <svg class="w-24 h-24 text-white/90"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-width="1.1"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M3 2v7a3 3 0 003 3h2a3 3 0 003-3V2 M7 2v20 M21 2c-4 0-6 4-6 8v3h6 M21 2v20"/>

                            </svg>

                        @endif

                    </div>

                </div>

            </div>

        </section>

        <!-- Notifikasi Berhasil -->
        @if (session('success'))

            <div class="bg-navy-50 border border-navy-200 rounded-2xl p-4 text-sm font-semibold text-navy-900">

                {{ session('success') }}

            </div>

        @endif

        <!-- Notifikasi Error -->
        @if (session('error'))

            <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-sm font-semibold text-rose-700">

                {{ session('error') }}

            </div>

        @endif

        <!-- ===================================================== -->
        <!-- DASHBOARD ADMINISTRATOR -->
        <!-- ===================================================== -->

        @if ($isAdmin)

            <section class="space-y-5">

                <div>

                    <h2 class="text-xl font-extrabold">
                        Ringkasan Marketplace
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Pantau perkembangan Foodora Market.
                    </p>

                </div>

                @php
                    $adminStats = [
                        [
                            'label' => 'Total Pengguna',
                            'value' => $totalUsers ?? null,
                        ],
                        [
                            'label' => 'Total Toko Vendor',
                            'value' => $totalShops ?? null,
                        ],
                        [
                            'label' => 'Total Produk Aktif',
                            'value' => $totalProducts ?? null,
                        ],
                        [
                            'label' => 'Total Transaksi',
                            'value' => $totalOrders ?? null,
                        ],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    @foreach ($adminStats as $stat)

                        <div class="foodora-card p-6">

                            <div class="w-11 h-11 bg-navy-50 rounded-xl flex items-center justify-center text-navy-900">

                                <svg class="w-5 h-5"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-width="1.7"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M3 3v18h18 M8 16v-5 M13 16V7 M18 16V4"/>

                                </svg>

                            </div>

                            <div class="text-3xl font-extrabold mt-5">

                                {{ $stat['value'] !== null ? number_format($stat['value']) : '—' }}

                            </div>

                            <p class="text-xs font-semibold text-slate-500 mt-2">

                                {{ $stat['label'] }}

                            </p>

                        </div>

                    @endforeach

                </div>

            </section>

            <!-- Pesan Bantuan Terbaru -->
            <section class="foodora-card p-6 space-y-5">

                <div class="flex flex-wrap items-center justify-between gap-3">

                    <div>

                        <h2 class="text-lg font-extrabold">
                            Pesan Bantuan Terbaru
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Pesan dari pelanggan dan seller.
                        </p>

                    </div>

                    <a href="{{ route('admin.chats.index') }}"
                       class="foodora-button px-4 py-3 text-xs">

                        Buka Live Chat →

                    </a>

                </div>

                @if (isset($recentTickets))

                    @forelse ($recentTickets as $ticket)

                        <div class="flex items-center justify-between gap-4 border-t border-slate-100 pt-4">

                            <div class="min-w-0">

                                <div class="font-bold text-sm">

                                    {{ $ticket->user?->name ?? 'Pengguna' }}

                                </div>

                                <div class="text-xs text-slate-500 mt-1 truncate">

                                    {{ $ticket->latestMessage?->body ?? 'Memulai percakapan bantuan' }}

                                </div>

                            </div>

                            <a href="{{ route('admin.chats.index', ['conversation_id' => $ticket->id]) }}"
                               class="bg-navy-50 text-navy-900 px-4 py-2 rounded-xl text-xs font-bold shrink-0">

                                Balas

                            </a>

                        </div>

                    @empty

                        <div class="text-center py-10 text-sm text-slate-400">

                            Belum ada pesan bantuan.

                        </div>

                    @endforelse

                @else

                    <div class="text-center py-10 text-sm text-slate-400">

                        Data pesan bantuan belum tersedia.

                    </div>

                @endif

            </section>

        @else

            <!-- ===================================================== -->
            <!-- DASHBOARD PELANGGAN -->
            <!-- ===================================================== -->

            <section class="space-y-5">

                <div class="flex items-center justify-between gap-4">

                    <div>

                        <h2 class="text-xl font-extrabold">
                            Aktivitas Belanja
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Ringkasan aktivitas akunmu.
                        </p>

                    </div>

                    <a href="{{ route('orders.index') }}"
                       class="text-xs font-bold text-navy-700 hover:underline">

                        Lihat Pesanan →

                    </a>

                </div>

                @php
                    $customerStats = [
                        [
                            'label' => 'Total Pesanan',
                            'value' => $myOrdersCount ?? null,
                            'route' => 'orders.index',
                            'icon' => 'M6 3h12v18l-3-2-3 2-3-2-3 2V3z M9 8h6 M9 12h6',
                        ],
                        [
                            'label' => 'Sedang Dikemas / Diantar',
                            'value' => $activeDeliveries ?? null,
                            'route' => 'orders.index',
                            'icon' => 'M2 4h13v13H2z M15 9h4l3 4v4h-7 M5 17v2 M18 17v2',
                        ],
                        [
                            'label' => 'Alamat Tersimpan',
                            'value' => $myAddressesCount ?? null,
                            'route' => 'profile.edit',
                            'icon' => 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1116 0z M12 7a3 3 0 100 6 3 3 0 000-6z',
                        ],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                    @foreach ($customerStats as $stat)

                        <a href="{{ route($stat['route']) }}"
                           class="foodora-card p-6 hover:border-navy-300 hover:-translate-y-1 transition duration-300">

                            <div class="flex items-center justify-between">

                                <div class="w-12 h-12 rounded-2xl bg-navy-50 flex items-center justify-center">

                                    <svg class="w-6 h-6 text-navy-800"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path stroke-width="1.7"
                                              stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="{{ $stat['icon'] }}"/>

                                    </svg>

                                </div>

                                <span class="text-slate-300 text-xl">
                                    ↗
                                </span>

                            </div>

                            <div class="text-4xl font-extrabold mt-5">

                                {{ $stat['value'] ?? '—' }}

                            </div>

                            <div class="text-xs font-semibold text-slate-500 mt-2">

                                {{ $stat['label'] }}

                            </div>

                        </a>

                    @endforeach

                </div>

            </section>

            <!-- ===================================================== -->
            <!-- KATALOG MAKANAN -->
            <!-- ===================================================== -->

            <section id="katalog-makanan"
                     class="scroll-mt-28 space-y-6"
                     x-data="foodCatalog()"
                     x-init="start()">

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">

                    <div>

                        <div class="text-[10px] uppercase tracking-[0.25em] text-navy-500 font-extrabold">

                            Discover Foodora

                        </div>

                        <h2 class="text-2xl md:text-3xl font-extrabold mt-2">

                            Mau makan apa hari ini?

                        </h2>

                        <p class="text-sm text-slate-500 mt-2">

                            Jelajahi berbagai makanan dari seller Foodora Market.

                        </p>

                    </div>

                    <!-- Pencarian Produk -->
                    <div class="relative w-full md:w-80">

                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <circle cx="11"
                                    cy="11"
                                    r="7"
                                    stroke-width="1.8"/>

                            <path d="m16 16 5 5"
                                  stroke-width="1.8"
                                  stroke-linecap="round"/>

                        </svg>

                        <input type="search"
                               x-model="search"
                               @input.debounce.400ms="loadProducts()"
                               maxlength="100"
                               placeholder="Cari makanan atau toko..."
                               class="w-full bg-white border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-sm focus:ring-2 focus:ring-navy-100">

                    </div>

                </div>

                <!-- Filter Kategori -->
                <div class="flex items-center gap-2.5 overflow-x-auto pb-3">

                    <button type="button"
                            @click="selectCategory('')"
                            :class="category === ''
                                ? 'bg-navy-900 text-white border-navy-900'
                                : 'bg-white text-slate-600 border-slate-200'"
                            class="shrink-0 px-5 py-3 rounded-full border text-xs font-bold transition">

                        Semua Menu

                    </button>

                    @foreach ($categories ?? collect() as $category)

                        <button type="button"
                                @click="selectCategory(@js($category->slug))"
                                :class="category === @js($category->slug)
                                    ? 'bg-navy-900 text-white border-navy-900'
                                    : 'bg-white text-slate-600 border-slate-200 hover:border-navy-300'"
                                class="shrink-0 px-5 py-3 rounded-full border text-xs font-bold transition">

                            {{ $category->name }}

                        </button>

                    @endforeach

                </div>

                <!-- Judul Produk -->
                <div class="flex items-center justify-between gap-4">

                    <h3 class="text-lg font-extrabold">

                        Menu Terbaru

                    </h3>

                    <div class="flex items-center gap-2 text-[11px] font-semibold text-navy-600">

                        <span class="w-2 h-2 rounded-full bg-navy-500"
                              :class="loading ? 'animate-pulse' : ''">

                        </span>

                        <span x-text="loading
                            ? 'Memperbarui...'
                            : (error
                                ? 'Koneksi terputus'
                                : 'Pembaruan otomatis')">

                        </span>

                    </div>

                </div>

                <!-- Notifikasi Koneksi Katalog -->
                <div x-show="error"
                     x-cloak
                     class="bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl p-4">

                    Katalog belum berhasil diperbarui.
                    Sistem akan mencoba kembali secara otomatis.

                    <button type="button"
                            @click="loadProducts()"
                            class="font-bold underline ml-2">

                        Coba lagi

                    </button>

                </div>

                <!-- Daftar Produk -->
                <div x-ref="productList"
                     :aria-busy="loading">

                    @if (isset($products))

                        @include('partials.dashboard-products', [
                            'products' => $products
                        ])

                    @else

                        <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center">

                            <p class="text-sm text-slate-500">
                                Data produk belum tersedia.
                            </p>

                            <button type="button"
                                    @click="loadProducts()"
                                    class="mt-4 text-xs font-bold text-navy-700 hover:underline">

                                Muat produk

                            </button>

                        </div>

                    @endif

                </div>

                <!-- Tombol Semua Menu -->
                <div class="text-center">

                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 border border-navy-200 bg-white text-navy-900 px-6 py-3 rounded-xl text-xs font-bold hover:bg-navy-50 transition">

                        Lihat Semua Menu →

                    </a>

                </div>

            </section>

            <!-- ===================================================== -->
            <!-- PESANAN TERAKHIR -->
            <!-- ===================================================== -->

            @if (isset($recentOrders) && $recentOrders->isNotEmpty())

                <section class="foodora-card p-6 space-y-5">

                    <div class="flex items-center justify-between gap-4">

                        <h2 class="text-lg font-extrabold">

                            Pesanan Terakhir

                        </h2>

                        <a href="{{ route('orders.index') }}"
                           class="text-xs font-bold text-navy-700 hover:underline">

                            Lihat Semua →

                        </a>

                    </div>

                    @foreach ($recentOrders as $order)

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-slate-100 pt-5">

                            <div>

                                <div class="font-extrabold text-sm">

                                    {{ $order->invoice_number }}

                                </div>

                                <div class="text-xs text-slate-500 mt-1">

                                    {{ $order->created_at->format('d M Y, H:i') }}

                                    · {{ $order->shopOrders->count() }} toko

                                </div>

                            </div>

                            <div class="flex items-center gap-4">

                                <div>

                                    <div class="text-[10px] text-slate-400">

                                        {{ $order->payment_status === 'paid' ? 'Lunas' : 'COD' }}

                                    </div>

                                    <div class="font-extrabold text-sm">

                                        Rp{{ number_format($order->grand_total, 0, ',', '.') }}

                                    </div>

                                </div>

                                <a href="{{ route('orders.show', $order) }}"
                                   class="foodora-button px-4 py-3 text-xs">

                                    Detail →

                                </a>

                            </div>

                        </div>

                    @endforeach

                </section>

            @endif

        @endif

    </div>

    <!-- ===================================================== -->
    <!-- JAVASCRIPT KATALOG OTOMATIS -->
    <!-- ===================================================== -->

    @unless ($isAdmin)

        @push('scripts')

            <script>

                function foodCatalog() {

                    return {

                        search: '',
                        category: '',
                        loading: false,
                        error: false,
                        timer: null,
                        controller: null,
                        requestId: 0,

                        start() {

                            this.timer = setInterval(() => {

                                if (!document.hidden && !this.loading) {

                                    this.loadProducts();

                                }

                            }, 10000);

                        },

                        selectCategory(value) {

                            this.category = value;

                            this.loadProducts();

                        },

                        async loadProducts() {

                            if (this.controller) {

                                this.controller.abort();

                            }

                            this.controller = new AbortController();

                            const currentRequest = ++this.requestId;

                            this.loading = true;
                            this.error = false;

                            try {

                                const endpoint = @js(
                                    \Illuminate\Support\Facades\Route::has('dashboard.products')
                                        ? route('dashboard.products')
                                        : null
                                );

                                if (!endpoint) {

                                    throw new Error(
                                        'Route dashboard.products belum tersedia'
                                    );

                                }

                                const url = new URL(
                                    endpoint,
                                    window.location.origin
                                );

                                url.searchParams.set(
                                    'search',
                                    this.search
                                );

                                url.searchParams.set(
                                    'category',
                                    this.category
                                );

                                const response = await fetch(url, {

                                    method: 'GET',

                                    credentials: 'same-origin',

                                    cache: 'no-store',

                                    signal: this.controller.signal,

                                    headers: {

                                        'X-Requested-With': 'XMLHttpRequest',

                                        'Accept': 'text/html'

                                    }

                                });

                                if (!response.ok || response.redirected) {

                                    throw new Error(
                                        'Gagal mengambil katalog'
                                    );

                                }

                                const html = await response.text();

                                if (currentRequest === this.requestId) {

                                    if (
                                        this.$refs.productList &&
                                        this.$refs.productList.innerHTML.trim() !== html.trim()
                                    ) {

                                        this.$refs.productList.innerHTML = html;

                                    }

                                }

                            } catch (error) {

                                if (
                                    error.name !== 'AbortError' &&
                                    currentRequest === this.requestId
                                ) {

                                    this.error = true;

                                    console.error(
                                        'Foodora Catalog:',
                                        error
                                    );

                                }

                            } finally {

                                if (currentRequest === this.requestId) {

                                    this.loading = false;

                                }

                            }

                        },

                        destroy() {

                            if (this.timer) {

                                clearInterval(this.timer);

                            }

                            if (this.controller) {

                                this.controller.abort();

                            }

                        }

                    };

                }

            </script>

        @endpush

    @endunless

</x-app-layout>