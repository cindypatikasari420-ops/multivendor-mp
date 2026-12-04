@php

    $adminUser = Auth::user();

    $pendingCount = \App\Models\Shop::where(
        'status',
        'pending'
    )->count();

    /*
    |--------------------------------------------------------------------------
    | Daftar Menu Administrator
    |--------------------------------------------------------------------------
    */

    $adminMenus = [

        [
            'title' => 'Dashboard',
            'route' => 'dashboard',
            'active' => 'dashboard',
            'icon' => 'layout-dashboard',
        ],


        [
            'title' => 'Pengguna',
            'route' => 'admin.users.index',
            'active' => 'admin.users.*',
            'icon' => 'users',
        ],

        [
            'title' => 'Produk',
            'route' => 'admin.products.index',
            'active' => 'admin.products.*',
            'icon' => 'package',
        ],

        [
            'title' => 'Kategori',
            'route' => 'admin.categories.index',
            'active' => 'admin.categories.*',
            'icon' => 'layers',
        ],

        [
            'title' => 'Pesanan',
            'route' => 'admin.orders.index',
            'active' => 'admin.orders.*',
            'icon' => 'shopping-bag',
        ],

        [
            'title' => 'Pembayaran',
            'route' => 'admin.payments.index',
            'active' => 'admin.payments.*',
            'icon' => 'wallet',
        ],

        [
            'title' => 'Pengiriman',
            'route' => 'admin.shipments.index',
            'active' => 'admin.shipments.*',
            'icon' => 'truck',
        ],

        [
            'title' => 'Laporan',
            'route' => 'admin.reports.index',
            'active' => 'admin.reports.*',
            'icon' => 'chart-no-axes-combined',
        ],

        [
            'title' => 'Bantuan',
            'route' => 'admin.chats.index',
            'active' => 'admin.chats.*',
            'icon' => 'messages-square',
        ],

        [
            'title' => 'Pengaturan',
            'route' => 'admin.settings.index',
            'active' => 'admin.settings.*',
            'icon' => 'settings',
        ],

    ];

    /*
    |--------------------------------------------------------------------------
    | Mencegah RouteNotFoundException
    |--------------------------------------------------------------------------
    */

    $adminMenus = array_values(
        array_filter(
            $adminMenus,
            fn ($menu) =>
                \Illuminate\Support\Facades\Route::has(
                    $menu['route']
                )
        )
    );

    /*
    |--------------------------------------------------------------------------
    | Pembagian Menu Utama dan Menu Lainnya
    |--------------------------------------------------------------------------
    */

    $mainMenus = array_slice(
        $adminMenus,
        0,
        6
    );

    $otherMenus = array_slice(
        $adminMenus,
        6
    );

    $otherActive = collect($otherMenus)->contains(
        fn ($menu) =>
            request()->routeIs($menu['active'])
    );

@endphp

<nav
    x-data="{
        mobileOpen: false,
        moreOpen: false,
        profileOpen: false
    }"

    @keydown.escape.window="
        mobileOpen = false;
        moreOpen = false;
        profileOpen = false;
    "

    class="sticky top-0 z-50 bg-white
           border-b border-slate-200
           shadow-sm"
>

    <div class="max-w-[1600px] mx-auto
                px-4 sm:px-6 lg:px-8">

        <div class="min-h-[84px]
                    flex items-center
                    justify-between gap-4">

            {{-- ========================================= --}}
            {{-- LOGO FOODORA --}}
            {{-- ========================================= --}}

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 shrink-0">

                <div class="w-12 h-12
                            rounded-2xl bg-navy-900
                            text-white flex
                            items-center justify-center
                            shadow-navy">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="25"
                         height="25"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/>

                        <path d="M7 2v20"/>

                        <path d="M21 2v20"/>

                        <path d="M21 2c-4 0-6 4-6 8v3h6"/>

                    </svg>

                </div>

                <div>

                    <h1 class="text-xl font-extrabold
                               tracking-tight text-navy-900">

                        Foodora<span class="text-navy-500">.</span>

                    </h1>

                    <p class="text-[9px] font-extrabold
                              tracking-[.18em]
                              text-slate-400">

                        ADMINISTRATOR

                    </p>

                </div>

            </a>

            {{-- ========================================= --}}
            {{-- MENU UTAMA ADMINISTRATOR DESKTOP --}}
            {{-- ========================================= --}}

            <div class="hidden xl:flex
                        items-center justify-center
                        flex-1 gap-1">

                @foreach ($mainMenus as $menu)

                    <a href="{{ route($menu['route']) }}"

                       class="relative inline-flex
                              items-center justify-center
                              gap-2 px-3 py-3
                              rounded-xl text-xs
                              font-bold whitespace-nowrap
                              transition-all duration-200

                              {{ request()->routeIs($menu['active'])
                                  ? 'bg-navy-900 text-white shadow-navy'
                                  : 'text-slate-600 hover:bg-navy-50 hover:text-navy-900' }}">

                        <i data-lucide="{{ $menu['icon'] }}"
                           class="w-4 h-4 shrink-0">
                        </i>

                        <span>

                            {{ $menu['title'] }}

                        </span>

                        @if (
                            $menu['route'] === 'admin.shops.index'
                            && $pendingCount > 0
                        )

                            <span class="min-w-[20px] h-5
                                         px-1 rounded-full
                                         bg-amber-100
                                         text-amber-700
                                         text-[10px]
                                         font-extrabold
                                         flex items-center
                                         justify-center">

                                {{ $pendingCount }}

                            </span>

                        @endif

                    </a>

                @endforeach

                {{-- ========================================= --}}
                {{-- DROPDOWN MENU LAINNYA --}}
                {{-- ========================================= --}}

                @if (count($otherMenus) > 0)

                    <div class="relative"

                         @click.outside="moreOpen = false">

                        <button type="button"

                                @click="
                                    moreOpen = !moreOpen;
                                    profileOpen = false;
                                "

                                :aria-expanded="moreOpen"

                                class="inline-flex items-center
                                       gap-2 px-3 py-3
                                       rounded-xl text-xs
                                       font-bold transition

                                       {{ $otherActive
                                           ? 'bg-navy-900 text-white shadow-navy'
                                           : 'text-slate-600 hover:bg-navy-50' }}">

                            <i data-lucide="grid-2x2"
                               class="w-4 h-4">
                            </i>

                            <span>

                                Lainnya

                            </span>

                            <i data-lucide="chevron-down"

                               class="w-3 h-3
                                      transition-transform"

                               :class="moreOpen
                                   ? 'rotate-180'
                                   : ''">

                            </i>

                        </button>

                        <div x-show="moreOpen"

                             x-cloak

                             x-transition

                             class="absolute right-0
                                    top-full mt-3
                                    w-64 bg-white
                                    rounded-2xl
                                    border border-slate-200
                                    shadow-xl p-2">

                            <div class="px-3 py-3
                                        border-b
                                        border-slate-100
                                        mb-2">

                                <p class="text-[10px]
                                          uppercase
                                          tracking-widest
                                          text-slate-400
                                          font-extrabold">

                                    Foodora Administrator

                                </p>

                                <p class="text-xs
                                          font-bold
                                          text-navy-900
                                          mt-1">

                                    Pengelolaan Marketplace

                                </p>

                            </div>

                            @foreach ($otherMenus as $menu)

                                <a href="{{ route($menu['route']) }}"

                                   class="flex items-center
                                          gap-3 px-3 py-3
                                          rounded-xl
                                          text-xs font-bold
                                          transition

                                          {{ request()->routeIs($menu['active'])
                                              ? 'bg-navy-900 text-white'
                                              : 'text-slate-600 hover:bg-navy-50 hover:text-navy-900' }}">

                                    <i data-lucide="{{ $menu['icon'] }}"
                                       class="w-4 h-4">
                                    </i>

                                    <span>

                                        {{ $menu['title'] }}

                                    </span>

                                </a>

                            @endforeach

                        </div>

                    </div>

                @endif

            </div>

            {{-- ========================================= --}}
            {{-- BAGIAN KANAN NAVBAR --}}
            {{-- ========================================= --}}

            <div class="flex items-center
                        gap-3 shrink-0">

                {{-- ========================================= --}}
                {{-- NOTIFIKASI TOKO --}}
                {{-- ========================================= --}}

                @if (
                    \Illuminate\Support\Facades\Route::has(
                        'admin.shops.index'
                    )
                )

                    <a href="{{ route('admin.shops.index', [
                            'status' => 'pending'
                        ]) }}"

                       title="{{ $pendingCount }} toko menunggu persetujuan"

                       aria-label="Persetujuan toko"

                       class="relative hidden sm:flex
                              w-11 h-11 items-center
                              justify-center rounded-xl
                              border border-slate-200
                              text-navy-900
                              hover:bg-navy-50
                              transition">

                        <i data-lucide="bell"
                           class="w-5 h-5">
                        </i>

                        @if ($pendingCount > 0)

                            <span class="absolute -top-1
                                         -right-1
                                         min-w-[19px]
                                         h-[19px] px-1
                                         bg-amber-500
                                         text-white
                                         rounded-full
                                         text-[9px]
                                         font-extrabold
                                         flex items-center
                                         justify-center
                                         border-2
                                         border-white">

                                {{ $pendingCount }}

                            </span>

                        @endif

                    </a>

                @endif

                {{-- ========================================= --}}
                {{-- PROFIL ADMINISTRATOR --}}
                {{-- ========================================= --}}

                <div class="relative"

                     @click.outside="profileOpen = false">

                    <button type="button"

                            @click="
                                profileOpen = !profileOpen;
                                moreOpen = false;
                                mobileOpen = false;
                            "

                            :aria-expanded="profileOpen"

                            class="flex items-center
                                   gap-3 p-2
                                   rounded-2xl
                                   border border-slate-200
                                   hover:bg-slate-50
                                   transition">

                        <div class="w-10 h-10
                                    rounded-xl bg-navy-900
                                    text-white
                                    flex items-center
                                    justify-center
                                    font-extrabold
                                    text-sm">

                            {{ strtoupper(
                                mb_substr(
                                    $adminUser->name,
                                    0,
                                    1
                                )
                            ) }}

                        </div>

                        <div class="hidden sm:block text-left">

                            <p class="text-xs font-extrabold
                                      text-navy-900
                                      max-w-[120px]
                                      truncate">

                                {{ $adminUser->name }}

                            </p>

                            <p class="text-[10px]
                                      text-slate-400">

                                Administrator

                            </p>

                        </div>

                        <i data-lucide="chevron-down"

                           class="hidden sm:block
                                  w-4 h-4
                                  text-slate-400
                                  transition-transform"

                           :class="profileOpen
                               ? 'rotate-180'
                               : ''">

                        </i>

                    </button>

                    {{-- DROPDOWN PROFIL --}}

                    <div x-show="profileOpen"

                         x-cloak

                         x-transition

                         class="absolute right-0
                                top-full mt-3
                                w-64 rounded-2xl
                                bg-white
                                border border-slate-200
                                shadow-xl
                                overflow-hidden">

                        <div class="p-4
                                    border-b
                                    border-slate-100">

                            <p class="text-sm
                                      font-extrabold
                                      text-navy-900">

                                {{ $adminUser->name }}

                            </p>

                            <p class="text-xs
                                      text-slate-400
                                      mt-1 break-all">

                                {{ $adminUser->email }}

                            </p>

                            <div class="inline-flex
                                        items-center
                                        gap-2 mt-3
                                        px-3 py-1.5
                                        rounded-full
                                        bg-navy-50
                                        text-navy-700
                                        text-[10px]
                                        font-extrabold">

                                <i data-lucide="shield-check"
                                   class="w-3 h-3">
                                </i>

                                Super Administrator

                            </div>

                        </div>

                        <div class="p-2">

                            @if (
                                \Illuminate\Support\Facades\Route::has(
                                    'profile.edit'
                                )
                            )

                                <a href="{{ route('profile.edit') }}"

                                   class="flex items-center
                                          gap-3 px-3 py-3
                                          rounded-xl
                                          text-xs font-bold
                                          text-slate-600
                                          hover:bg-navy-50
                                          transition">

                                    <i data-lucide="user-round"
                                       class="w-4 h-4">
                                    </i>

                                    Profil Saya

                                </a>

                            @endif

                            @if (
                                \Illuminate\Support\Facades\Route::has(
                                    'admin.settings.index'
                                )
                            )

                                <a href="{{ route('admin.settings.index') }}"

                                   class="flex items-center
                                          gap-3 px-3 py-3
                                          rounded-xl
                                          text-xs font-bold
                                          text-slate-600
                                          hover:bg-navy-50
                                          transition">

                                    <i data-lucide="settings"
                                       class="w-4 h-4">
                                    </i>

                                    Pengaturan Marketplace

                                </a>

                            @endif

                            <div class="border-t
                                        border-slate-100
                                        my-2">
                            </div>

                            <form method="POST"
                                  action="{{ route('logout') }}">

                                @csrf

                                <button type="submit"

                                        class="w-full
                                               flex items-center
                                               gap-3 px-3 py-3
                                               rounded-xl
                                               text-xs
                                               font-bold
                                               text-rose-600
                                               hover:bg-rose-50
                                               transition">

                                    <i data-lucide="log-out"
                                       class="w-4 h-4">
                                    </i>

                                    Keluar

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                {{-- ========================================= --}}
                {{-- TOMBOL MENU RESPONSIVE --}}
                {{-- ========================================= --}}

                <button type="button"

                        @click="
                            mobileOpen = !mobileOpen;
                            profileOpen = false;
                            moreOpen = false;
                        "

                        :aria-expanded="mobileOpen"

                        aria-label="Buka menu administrator"

                        class="xl:hidden
                               w-11 h-11
                               rounded-xl
                               border border-slate-200
                               flex items-center
                               justify-center
                               text-navy-900
                               hover:bg-navy-50
                               transition">

                    <span x-show="!mobileOpen">

                        <i data-lucide="menu"
                           class="w-5 h-5">
                        </i>

                    </span>

                    <span x-show="mobileOpen"
                          x-cloak>

                        <i data-lucide="x"
                           class="w-5 h-5">
                        </i>

                    </span>

                </button>

            </div>

        </div>

    </div>

    {{-- ========================================= --}}
    {{-- NAVIGASI RESPONSIVE MOBILE --}}
    {{-- ========================================= --}}

    <div x-show="mobileOpen"

         x-cloak

         x-transition

         class="xl:hidden
                border-t border-slate-100
                bg-white
                max-h-[75vh]
                overflow-y-auto">

        <div class="px-4 py-5">

            <p class="text-[10px]
                      font-extrabold uppercase
                      tracking-widest
                      text-slate-400 mb-4">

                Menu Administrator

            </p>

            <div class="grid grid-cols-2
                        sm:grid-cols-3 gap-2">

                @foreach ($adminMenus as $menu)

                    <a href="{{ route($menu['route']) }}"

                       class="flex items-center
                              gap-3 px-4 py-4
                              rounded-xl
                              text-xs font-bold
                              transition

                              {{ request()->routeIs($menu['active'])
                                  ? 'bg-navy-900 text-white'
                                  : 'bg-slate-50 text-slate-600 hover:bg-navy-100' }}">

                        <i data-lucide="{{ $menu['icon'] }}"
                           class="w-4 h-4 shrink-0">
                        </i>

                        <span>

                            {{ $menu['title'] }}

                        </span>

                        @if (
                            $menu['route'] === 'admin.shops.index'
                            && $pendingCount > 0
                        )

                            <span class="ml-auto
                                         bg-amber-100
                                         text-amber-700
                                         rounded-full
                                         px-2 py-1
                                         text-[10px]
                                         font-extrabold">

                                {{ $pendingCount }}

                            </span>

                        @endif

                    </a>

                @endforeach

            </div>

            @if (
                $pendingCount > 0
                && \Illuminate\Support\Facades\Route::has(
                    'admin.shops.index'
                )
            )

                <a href="{{ route('admin.shops.index', [
                        'status' => 'pending'
                    ]) }}"

                   class="flex items-center
                          gap-3 mt-4 p-4
                          rounded-xl
                          bg-amber-50
                          border border-amber-100
                          text-amber-700
                          text-xs font-bold">

                    <i data-lucide="bell"
                       class="w-4 h-4">
                    </i>

                    {{ $pendingCount }}
                    toko menunggu persetujuan

                </a>

            @endif

        </div>

    </div>

</nav>

{{-- ========================================= --}}
{{-- LUCIDE ICONS --}}
{{-- ========================================= --}}

@once

    @push('scripts')

        <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js">
        </script>

        <script>

            if (window.lucide) {

                window.lucide.createIcons();

            }

        </script>

    @endpush

@endonce