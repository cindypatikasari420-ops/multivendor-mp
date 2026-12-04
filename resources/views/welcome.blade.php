<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Foodora Market - Temukan Rasa Favoritmu</title>

    <meta name="description"
          content="Foodora Market, marketplace makanan dan minuman dari berbagai toko pilihan.">

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap"
          rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script defer
            src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
    </script>

    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            50: '#F0F4F9',
                            100: '#E0E8F2',
                            200: '#C4D3E5',
                            300: '#9AB2CF',
                            400: '#6E8FB7',
                            500: '#4B709C',
                            600: '#36577F',
                            700: '#294567',
                            800: '#1E3552',
                            900: '#102440',
                            950: '#08172C'
                        }
                    },

                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif']
                    },

                    boxShadow: {
                        soft: '0 8px 35px rgba(16, 36, 64, 0.06)',
                        card: '0 15px 40px rgba(16, 36, 64, 0.12)'
                    }
                }
            }
        };
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
        }

        [x-cloak] {
            display: none !important;
        }

        ::selection {
            background: #102440;
            color: #FFFFFF;
        }

        .hero-pattern {
            background-image: radial-gradient(
                rgba(255,255,255,.10) 1px,
                transparent 1px
            );

            background-size: 24px 24px;
        }

        .hero-image {
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .hero-image {
                animation: none;
            }
        }

        .category-card {
            transition: all .25s ease;
        }

        .category-card:hover {
            transform: translateY(-5px);
        }

        .product-card {
            transition: all .3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        #katalog,
        #kategori {
            scroll-margin-top: 160px;
        }
    </style>
</head>

<body class="text-navy-900 antialiased"
      x-data="{ mobileMenu: false }">

    <!-- ====================================== -->
    <!-- DATA KATEGORI DARI DATABASE -->
    <!-- ====================================== -->

    @php

        $allowedCategories = [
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

        $foodCategories = $categories
            ->whereIn('slug', $allowedCategories)
            ->sortBy(function ($category) use ($allowedCategories) {
                return array_search(
                    $category->slug,
                    $allowedCategories,
                    true
                );
            })
            ->values();

        $cartCount = auth()->check()
            ? auth()->user()->carts()->sum('quantity')
            : 0;

    @endphp

    <!-- ====================================== -->
    <!-- TOP BAR -->
    <!-- ====================================== -->

    <div class="bg-navy-950 text-white">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8
                    py-2.5 flex items-center justify-between gap-4">

            <div class="flex items-center gap-2 text-[11px] sm:text-xs">

                <i data-lucide="truck" class="w-4 h-4"></i>

                <span>
                    Pesan makanan favoritmu dengan mudah
                </span>

            </div>

            <div class="hidden md:flex items-center gap-5 text-xs">

                <span class="flex items-center gap-1.5">

                    <i data-lucide="shield-check" class="w-4 h-4"></i>

                    Pembayaran Aman

                </span>

                <span class="w-px h-3 bg-white/20"></span>

                <a href="{{ route('register') }}"
                   class="hover:text-navy-200 transition">

                    Daftar sebagai Penjual

                </a>

            </div>

        </div>

    </div>

    <!-- ====================================== -->
    <!-- NAVBAR -->
    <!-- ====================================== -->

    <header class="sticky top-0 z-50 bg-white/95
                   backdrop-blur-xl border-b border-slate-200">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="h-20 flex items-center justify-between gap-5">

                <!-- LOGO -->

                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 shrink-0">

                    <div class="w-11 h-11 rounded-2xl bg-navy-900
                                text-white flex items-center justify-center
                                shadow-lg shadow-navy-900/15">

                        <i data-lucide="utensils-crossed"
                           class="w-6 h-6"></i>

                    </div>

                    <div>

                        <div class="text-xl font-extrabold
                                    tracking-tight leading-none">

                            Foodora<span class="text-navy-500">.</span>

                        </div>

                        <div class="text-[9px] uppercase
                                    tracking-[.25em] font-bold
                                    text-slate-400 mt-1.5">

                            Food Market

                        </div>

                    </div>

                </a>

                <!-- DESKTOP SEARCH -->

                <form action="{{ route('home') }}"
                      method="GET"
                      class="hidden md:block flex-1 max-w-xl">

                    @if(request('category'))

                        <input type="hidden"
                               name="category"
                               value="{{ request('category') }}">

                    @endif

                    @if(request('shop'))

                        <input type="hidden"
                               name="shop"
                               value="{{ request('shop') }}">

                    @endif

                    <div class="relative">

                        <i data-lucide="search"
                           class="absolute left-4 top-1/2
                                  -translate-y-1/2 w-5 h-5
                                  text-slate-400"></i>

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               aria-label="Cari makanan"
                               placeholder="Mau makan apa hari ini?"
                               class="w-full bg-slate-50 border
                                      border-slate-200 rounded-2xl
                                      py-3.5 pl-12 pr-24 text-sm
                                      outline-none focus:bg-white
                                      focus:border-navy-500
                                      focus:ring-4 focus:ring-navy-100
                                      transition">

                        <button type="submit"
                                class="absolute right-1.5 top-1.5
                                       bottom-1.5 px-5 rounded-xl
                                       bg-navy-900 text-white
                                       text-xs font-bold
                                       hover:bg-navy-700 transition">

                            Cari

                        </button>

                    </div>

                </form>

                <!-- NAVBAR ACTIONS -->

                <div class="flex items-center gap-2 sm:gap-3">

                    <a href="{{ route('cart.index') }}"
                       aria-label="Keranjang belanja"
                       title="Keranjang"
                       class="relative w-11 h-11 rounded-xl
                              border border-slate-200
                              flex items-center justify-center
                              hover:bg-navy-50 hover:border-navy-300
                              transition">

                        <i data-lucide="shopping-bag"
                           class="w-5 h-5"></i>

                        @auth

                            @if($cartCount > 0)

                                <span class="absolute -top-1 -right-1
                                             min-w-[19px] h-[19px]
                                             px-1 bg-navy-900
                                             border-2 border-white
                                             text-white text-[9px]
                                             font-bold rounded-full
                                             flex items-center justify-center">

                                    {{ $cartCount }}

                                </span>

                            @endif

                        @endauth

                    </a>

                    <div class="hidden sm:block w-px h-8 bg-slate-200"></div>

                    @auth

                        @if(Auth::user()->hasRole('vendor'))

                            <a href="{{ route('vendor.products.index') }}"
                               class="hidden lg:flex items-center gap-2
                                      px-4 py-3 rounded-xl bg-navy-50
                                      text-navy-900 text-xs font-bold
                                      hover:bg-navy-100 transition">

                                <i data-lucide="store"
                                   class="w-4 h-4"></i>

                                Seller Center

                            </a>

                        @endif

                        <a href="{{ route('dashboard') }}"
                           class="hidden sm:flex items-center gap-2
                                  bg-navy-900 text-white rounded-xl
                                  px-5 py-3 text-sm font-bold
                                  hover:bg-navy-700 transition">

                            <i data-lucide="layout-dashboard"
                               class="w-4 h-4"></i>

                            Dashboard

                        </a>

                    @else

                        <a href="{{ route('login') }}"
                           class="hidden sm:inline-flex px-5 py-3
                                  rounded-xl border border-navy-900
                                  text-navy-900 text-sm font-bold
                                  hover:bg-navy-50 transition">

                            Masuk

                        </a>

                        <a href="{{ route('register') }}"
                           class="hidden sm:inline-flex px-5 py-3
                                  rounded-xl bg-navy-900 text-white
                                  text-sm font-bold
                                  hover:bg-navy-700 transition">

                            Daftar

                        </a>

                    @endauth

                    <button type="button"
                            @click="mobileMenu = !mobileMenu"
                            :aria-expanded="mobileMenu"
                            aria-label="Buka menu"
                            class="sm:hidden w-11 h-11 rounded-xl
                                   border border-slate-200
                                   flex items-center justify-center">

                        <i data-lucide="menu" class="w-5 h-5"></i>

                    </button>

                </div>

            </div>

            <!-- MOBILE SEARCH -->

            <form action="{{ route('home') }}"
                  method="GET"
                  class="md:hidden pb-4">

                @if(request('category'))

                    <input type="hidden"
                           name="category"
                           value="{{ request('category') }}">

                @endif

                @if(request('shop'))

                    <input type="hidden"
                           name="shop"
                           value="{{ request('shop') }}">

                @endif

                <div class="relative">

                    <i data-lucide="search"
                       class="absolute left-4 top-1/2
                              -translate-y-1/2 w-5 h-5
                              text-slate-400"></i>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           aria-label="Cari makanan"
                           placeholder="Cari makanan favoritmu..."
                           class="w-full rounded-xl border
                                  border-slate-200 bg-slate-50
                                  py-3 pl-12 pr-16 text-sm
                                  outline-none focus:border-navy-500">

                    <button type="submit"
                            aria-label="Cari"
                            class="absolute right-2 top-1/2
                                   -translate-y-1/2 bg-navy-900
                                   text-white rounded-lg p-2">

                        <i data-lucide="arrow-right"
                           class="w-4 h-4"></i>

                    </button>

                </div>

            </form>

            <!-- MOBILE MENU -->

            <div x-show="mobileMenu"
                 x-transition
                 x-cloak
                 class="sm:hidden border-t border-slate-100
                        py-4 space-y-2">

                @auth

                    <a href="{{ route('dashboard') }}"
                       class="block px-4 py-3 rounded-xl
                              bg-navy-50 text-sm font-bold">

                        Dashboard

                    </a>

                    @if(Auth::user()->hasRole('vendor'))

                        <a href="{{ route('vendor.products.index') }}"
                           class="block px-4 py-3 rounded-xl
                                  bg-navy-50 text-sm font-bold">

                            Seller Center

                        </a>

                    @endif

                @else

                    <a href="{{ route('login') }}"
                       class="block text-center px-4 py-3
                              rounded-xl border border-navy-900
                              text-sm font-bold">

                        Masuk

                    </a>

                    <a href="{{ route('register') }}"
                       class="block text-center px-4 py-3
                              rounded-xl bg-navy-900 text-white
                              text-sm font-bold">

                        Daftar Sekarang

                    </a>

                @endauth

            </div>

        </div>

    </header>

    <!-- ====================================== -->
    <!-- MAIN CONTENT -->
    <!-- ====================================== -->

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8
                 py-6 md:py-10 space-y-12">

        <!-- HERO BANNER -->

        <section class="relative overflow-hidden rounded-[30px]
                        bg-gradient-to-br from-navy-950
                        via-navy-900 to-navy-700
                        text-white shadow-card">

            <div class="absolute inset-0 hero-pattern opacity-50"></div>

            <div class="absolute -top-32 -right-20 w-96 h-96
                        rounded-full bg-white/5 blur-3xl"></div>

            <div class="relative grid lg:grid-cols-2 items-center
                        min-h-[400px]">

                <div class="p-7 sm:p-10 lg:p-14 z-10">

                    <div class="inline-flex items-center gap-2
                                px-3.5 py-2 rounded-full
                                bg-white/10 border border-white/15
                                text-[10px] sm:text-xs
                                font-bold tracking-wider uppercase">

                        <i data-lucide="sparkles"
                           class="w-4 h-4"></i>

                        Your Daily Food Destination

                    </div>

                    <h1 class="mt-6 text-4xl sm:text-5xl
                               xl:text-6xl font-extrabold
                               leading-[1.15] tracking-tight">

                        Lagi lapar?

                        <span class="block text-navy-200">

                            Temukan rasa favoritmu.

                        </span>

                    </h1>

                    <p class="mt-5 text-sm sm:text-base
                              text-slate-300 leading-relaxed max-w-lg">

                        Dari makanan manis, camilan gurih, hingga
                        hidangan favorit sehari-hari. Temukan
                        berbagai pilihan makanan lezat dari
                        toko pilihan di Foodora Market.

                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">

                        <a href="#katalog"
                           class="inline-flex items-center gap-3
                                  bg-white text-navy-900
                                  rounded-xl px-6 py-3.5
                                  text-sm font-extrabold
                                  hover:bg-navy-100 transition">

                            Pesan Sekarang

                            <i data-lucide="arrow-up-right"
                               class="w-4 h-4"></i>

                        </a>

                        @guest

                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-2
                                      rounded-xl px-5 py-3.5
                                      border border-white/25
                                      bg-white/5 text-white
                                      text-sm font-bold
                                      hover:bg-white/15 transition">

                                <i data-lucide="store"
                                   class="w-4 h-4"></i>

                                Buka Toko

                            </a>

                        @endguest

                    </div>

                    <div class="mt-8 flex flex-wrap gap-5
                                text-xs text-slate-300">

                        <span class="flex items-center gap-2">

                            <i data-lucide="check-circle"
                               class="w-4 h-4"></i>

                            Mendukung COD

                        </span>

                        <span class="flex items-center gap-2">

                            <i data-lucide="shield-check"
                               class="w-4 h-4"></i>

                            Pembayaran Aman

                        </span>

                    </div>

                </div>

                <!-- HERO IMAGE -->

                <div class="relative flex items-center
                            justify-center p-8 lg:p-10">

                    <div class="absolute w-72 h-72 lg:w-96 lg:h-96
                                border border-white/10 rounded-full"></div>

                    <div class="absolute w-64 h-64 lg:w-80 lg:h-80
                                border border-white/10 rounded-full"></div>

                    <div class="relative hero-image">

                        <img
                            src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=85"
                            alt="Hidangan makanan sehat"
                            class="w-64 h-64 sm:w-80 sm:h-80
                                   lg:w-[370px] lg:h-[370px]
                                   object-cover rounded-full
                                   border-[10px] border-white/10
                                   shadow-2xl"
                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">

                        <div class="hidden w-64 h-64 sm:w-80 sm:h-80
                                    rounded-full bg-white/10
                                    flex items-center justify-center
                                    text-8xl">

                            🍱

                        </div>

                        <div class="absolute -left-4 top-8
                                    bg-white text-navy-900
                                    rounded-2xl p-3 shadow-xl
                                    flex items-center gap-3">

                            <div class="w-10 h-10 bg-navy-50
                                        rounded-xl flex items-center
                                        justify-center text-xl">

                                🍽️

                            </div>

                            <div>

                                <p class="text-[10px] text-slate-400">
                                    Jelajahi
                                </p>

                                <p class="text-xs font-extrabold">
                                    Menu Favorit
                                </p>

                            </div>

                        </div>

                        <div class="absolute -right-3 bottom-8
                                    bg-white text-navy-900
                                    rounded-2xl p-3 shadow-xl
                                    flex items-center gap-3">

                            <div class="w-10 h-10 bg-navy-50
                                        rounded-xl flex items-center
                                        justify-center text-xl">

                                🛍️

                            </div>

                            <div>

                                <p class="text-[10px] text-slate-400">
                                    Belanja
                                </p>

                                <p class="text-xs font-extrabold">
                                    Dari Toko Lokal
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ====================================== -->
        <!-- SERVICE FEATURES -->
        <!-- ====================================== -->

        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            <div class="bg-white border border-slate-200
                        rounded-2xl p-4 flex items-center gap-3">

                <div class="w-11 h-11 shrink-0 bg-navy-50
                            rounded-xl flex items-center justify-center">

                    <i data-lucide="utensils"
                       class="w-5 h-5 text-navy-900"></i>

                </div>

                <div>

                    <h3 class="text-xs sm:text-sm font-extrabold">
                        Menu Beragam
                    </h3>

                    <p class="text-[10px] sm:text-xs text-slate-500 mt-1">
                        Banyak pilihan rasa
                    </p>

                </div>

            </div>

            <div class="bg-white border border-slate-200
                        rounded-2xl p-4 flex items-center gap-3">

                <div class="w-11 h-11 shrink-0 bg-navy-50
                            rounded-xl flex items-center justify-center">

                    <i data-lucide="store"
                       class="w-5 h-5 text-navy-900"></i>

                </div>

                <div>

                    <h3 class="text-xs sm:text-sm font-extrabold">
                        Toko Lokal
                    </h3>

                    <p class="text-[10px] sm:text-xs text-slate-500 mt-1">
                        Dukung usaha lokal
                    </p>

                </div>

            </div>

            <div class="bg-white border border-slate-200
                        rounded-2xl p-4 flex items-center gap-3">

                <div class="w-11 h-11 shrink-0 bg-navy-50
                            rounded-xl flex items-center justify-center">

                    <i data-lucide="wallet"
                       class="w-5 h-5 text-navy-900"></i>

                </div>

                <div>

                    <h3 class="text-xs sm:text-sm font-extrabold">
                        Bayar Mudah
                    </h3>

                    <p class="text-[10px] sm:text-xs text-slate-500 mt-1">
                        COD dan pembayaran online
                    </p>

                </div>

            </div>

            <div class="bg-white border border-slate-200
                        rounded-2xl p-4 flex items-center gap-3">

                <div class="w-11 h-11 shrink-0 bg-navy-50
                            rounded-xl flex items-center justify-center">

                    <i data-lucide="map-pin"
                       class="w-5 h-5 text-navy-900"></i>

                </div>

                <div>

                    <h3 class="text-xs sm:text-sm font-extrabold">
                        Pengantaran
                    </h3>

                    <p class="text-[10px] sm:text-xs text-slate-500 mt-1">
                        Tentukan lokasi tujuan
                    </p>

                </div>

            </div>

        </section>

        <!-- ====================================== -->
        <!-- SEMBILAN KATEGORI MAKANAN -->
        <!-- ====================================== -->

        <section id="kategori">

            <div class="flex items-end justify-between gap-4 mb-6">

                <div>

                    <div class="flex items-center gap-2 mb-2">

                        <span class="w-6 h-0.5 bg-navy-500"></span>

                        <span class="text-[10px] font-extrabold
                                     uppercase tracking-[.2em]
                                     text-navy-500">

                            Explore Our Menu

                        </span>

                    </div>

                    <h2 class="text-2xl md:text-3xl
                               font-extrabold tracking-tight">

                        Jelajahi Kategori

                    </h2>

                    <p class="text-sm text-slate-500 mt-2">

                        Pilih makanan sesuai selera dan suasana hatimu.

                    </p>

                </div>

                @if(request('category') || request('search') || request('shop'))

                    <a href="{{ route('home') }}"
                       class="shrink-0 flex items-center gap-1.5
                              text-xs font-bold text-navy-700
                              hover:underline">

                        <i data-lucide="x" class="w-4 h-4"></i>

                        Reset Filter

                    </a>

                @endif

            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3
                        lg:grid-cols-5 xl:grid-cols-9 gap-3">

                @forelse($foodCategories as $category)

                    <a href="{{ route('home', array_filter([
                                'category' => $category->slug,
                                'search' => request('search'),
                                'shop' => request('shop')
                            ])) }}#katalog"

                       class="category-card group flex flex-col
                              items-center text-center
                              rounded-2xl border p-4
                              {{ request('category') === $category->slug
                                  ? 'bg-navy-900 text-white border-navy-900 shadow-lg'
                                  : 'bg-white border-slate-200 hover:border-navy-300 hover:shadow-soft' }}">

                        <div class="w-16 h-16 rounded-2xl
                                    flex items-center justify-center
                                    text-3xl mb-3
                                    {{ request('category') === $category->slug
                                        ? 'bg-white/10'
                                        : 'bg-navy-50 group-hover:bg-navy-100' }}
                                    transition">

                            {{ $category->icon ?? '🍽️' }}

                        </div>

                        <h3 class="text-xs font-extrabold leading-relaxed">

                            {{ $category->name }}

                        </h3>

                        <span class="mt-1.5 text-[10px]
                                     {{ request('category') === $category->slug
                                         ? 'text-navy-200'
                                         : 'text-slate-400' }}">

                            {{ $category->products_count }} menu

                        </span>

                    </a>

                @empty

                    <div class="col-span-full bg-white
                                rounded-2xl border border-slate-200
                                p-8 text-center text-slate-500">

                        Kategori makanan belum tersedia.

                    </div>

                @endforelse

            </div>

        </section>

        <!-- ====================================== -->
        <!-- PROMOTIONAL BANNER -->
        <!-- ====================================== -->

        <section class="grid md:grid-cols-2 gap-5">

            <a href="{{ route('home', ['category' => 'makanan-manis']) }}#katalog"
               class="group relative overflow-hidden
                      rounded-3xl bg-navy-50 border
                      border-navy-100 min-h-[190px]
                      flex items-center p-6 sm:p-8">

                <div class="relative z-10 w-[60%]">

                    <span class="text-[10px] uppercase
                                 tracking-widest font-extrabold
                                 text-navy-500">

                        Sweet Moments

                    </span>

                    <h3 class="mt-2 text-xl sm:text-2xl
                               font-extrabold leading-tight">

                        Maniskan Harimu

                    </h3>

                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">

                        Dessert dan camilan manis untuk menemani harimu.

                    </p>

                    <span class="mt-4 inline-flex items-center gap-2
                                 text-xs font-extrabold">

                        Lihat Menu

                        <i data-lucide="arrow-right"
                           class="w-4 h-4"></i>

                    </span>

                </div>

                <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=500&q=80"
                     alt="Kue cokelat"
                     loading="lazy"
                     class="absolute right-0 top-0
                            w-[38%] h-full object-cover
                            group-hover:scale-105 transition duration-500"
                     onerror="this.style.display='none'">

            </a>

            <a href="{{ route('home', ['category' => 'makanan-pedas']) }}#katalog"
               class="group relative overflow-hidden
                      rounded-3xl bg-navy-900 text-white
                      min-h-[190px] flex items-center
                      p-6 sm:p-8">

                <div class="relative z-10 w-[60%]">

                    <span class="text-[10px] uppercase
                                 tracking-widest font-extrabold
                                 text-navy-200">

                        Spicy Favorites

                    </span>

                    <h3 class="mt-2 text-xl sm:text-2xl
                               font-extrabold leading-tight">

                        Berani Lebih Pedas?

                    </h3>

                    <p class="mt-2 text-xs text-slate-300 leading-relaxed">

                        Temukan hidangan pedas yang menggugah selera.

                    </p>

                    <span class="mt-4 inline-flex items-center gap-2
                                 text-xs font-extrabold">

                        Lihat Menu

                        <i data-lucide="arrow-right"
                           class="w-4 h-4"></i>

                    </span>

                </div>

                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=500&q=80"
                     alt="Hidangan pizza"
                     loading="lazy"
                     class="absolute right-0 top-0
                            w-[38%] h-full object-cover
                            group-hover:scale-105 transition duration-500"
                     onerror="this.style.display='none'">

            </a>

        </section>

        <!-- ====================================== -->
        <!-- KATALOG PRODUK ASLI SELLER -->
        <!-- ====================================== -->

        <section id="katalog">

            <div class="flex items-end justify-between gap-4 mb-7">

                <div>

                    <div class="flex items-center gap-2 mb-2">

                        <span class="w-6 h-0.5 bg-navy-500"></span>

                        <span class="text-[10px] font-extrabold
                                     uppercase tracking-[.2em]
                                     text-navy-500">

                            Food Selection

                        </span>

                    </div>

                    <h2 class="text-2xl md:text-3xl
                               font-extrabold tracking-tight">

                        @if(request('search'))

                            Hasil pencarian "{{ request('search') }}"

                        @elseif(request('category'))

                            {{ $foodCategories->firstWhere(
                                'slug',
                                request('category')
                            )?->name ?? 'Kategori Makanan' }}

                        @elseif(request('shop'))

                            Menu Toko

                        @else

                            Menu Favorit Untukmu

                        @endif

                    </h2>

                    <p class="mt-2 text-sm text-slate-500">

                        Temukan menu pilihan dari berbagai toko makanan.

                    </p>

                </div>

                <div class="hidden sm:flex items-center gap-2
                            text-xs text-slate-500">

                    <i data-lucide="layout-grid"
                       class="w-4 h-4"></i>

                    {{ $products->total() }} menu

                </div>

            </div>

            @if($products->count() > 0)

                <div class="grid grid-cols-2 sm:grid-cols-3
                            lg:grid-cols-4 gap-4 md:gap-6">

                    @foreach($products as $product)

                        @php

                            /*
                            |--------------------------------------------------------------------------
                            | Stok Asli Produk Seller
                            |--------------------------------------------------------------------------
                            */

                            $totalStock = $product->variants->isNotEmpty()
                                ? (int) $product->variants->sum('stock')
                                : (int) $product->stock;

                            /*
                            |--------------------------------------------------------------------------
                            | Harga Asli Produk Seller
                            |--------------------------------------------------------------------------
                            */

                            if ($product->variants->isNotEmpty()) {

                                $minPrice = (float) $product->variants->min('price');

                                $maxPrice = (float) $product->variants->max('price');

                                if ($minPrice !== $maxPrice) {

                                    $displayPrice =
                                        'Rp ' . number_format($minPrice, 0, ',', '.')
                                        . ' - Rp '
                                        . number_format($maxPrice, 0, ',', '.');

                                } else {

                                    $displayPrice =
                                        'Rp ' . number_format($minPrice, 0, ',', '.');

                                }

                            } else {

                                $displayPrice =
                                    'Rp ' . number_format(
                                        (float) $product->price,
                                        0,
                                        ',',
                                        '.'
                                    );

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | Foto Asli Produk Seller
                            |--------------------------------------------------------------------------
                            */

                            $imagePath = $product->image;

                            if (
                                empty($imagePath)
                                && $product->variants->isNotEmpty()
                            ) {

                                $imagePath = $product->variants
                                    ->first(function ($variant) {

                                        return !empty($variant->image);

                                    })?->image;

                            }

                            $imageUrl = null;

                            if (!empty($imagePath)) {

                                if (
                                    \Illuminate\Support\Str::startsWith(
                                        $imagePath,
                                        ['http://', 'https://']
                                    )
                                ) {

                                    $imageUrl = $imagePath;

                                } elseif (
                                    \Illuminate\Support\Str::startsWith(
                                        $imagePath,
                                        'storage/'
                                    )
                                ) {

                                    $imageUrl = asset($imagePath);

                                } else {

                                    $imageUrl = asset(
                                        'storage/' . ltrim($imagePath, '/')
                                    );

                                }

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | Rating Asli Produk
                            |--------------------------------------------------------------------------
                            */

                            $reviewCount = $product->reviews->count();

                            $averageRating = $reviewCount > 0
                                ? number_format(
                                    $product->reviews->avg('rating'),
                                    1
                                )
                                : null;

                            /*
                            |--------------------------------------------------------------------------
                            | URL Detail Produk
                            |--------------------------------------------------------------------------
                            | Menggunakan slug asli produk dari database.
                            | Sesuai dengan route products.show.
                            |--------------------------------------------------------------------------
                            */

                            $productUrl = route(
                                'products.show',
                                $product->slug
                            );

                        @endphp

                        <!-- DETAIL PRODUK SELLER -->

                        <a href="{{ $productUrl }}"
                           class="product-card group bg-white
                                  border border-slate-200
                                  rounded-[24px] overflow-hidden
                                  hover:shadow-card
                                  flex flex-col">

                            <!-- FOTO PRODUK -->

                            <div class="relative aspect-[4/3]
                                        bg-navy-50 overflow-hidden">

                                @if($imageUrl)

                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $product->name }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover
                                                group-hover:scale-105
                                                transition duration-500"
                                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">

                                    <div class="hidden w-full h-full
                                                flex flex-col items-center
                                                justify-center bg-navy-50">

                                        <span class="text-5xl">

                                            {{ $product->category?->icon ?? '🍽️' }}

                                        </span>

                                        <span class="text-xs text-slate-400 mt-3">

                                            Foto belum tersedia

                                        </span>

                                    </div>

                                @else

                                    <div class="w-full h-full
                                                flex flex-col items-center
                                                justify-center
                                                bg-gradient-to-br
                                                from-navy-50 to-navy-100">

                                        <span class="text-5xl sm:text-6xl
                                                     group-hover:scale-110
                                                     transition">

                                            {{ $product->category?->icon ?? '🍽️' }}

                                        </span>

                                        <span class="mt-3 text-[10px]
                                                     font-medium text-navy-400">

                                            Foodora Menu

                                        </span>

                                    </div>

                                @endif

                                <!-- KATEGORI PRODUK -->

                                <span class="absolute top-3 left-3
                                             bg-white/95 backdrop-blur
                                             rounded-lg px-2.5 py-1.5
                                             text-[9px] sm:text-[10px]
                                             font-extrabold text-navy-900
                                             shadow-sm">

                                    {{ $product->category?->name ?? 'Makanan' }}

                                </span>

                                <!-- STOK HABIS -->

                                @if($totalStock <= 0)

                                    <span class="absolute bottom-3 left-3
                                                 bg-navy-950 text-white
                                                 text-[10px] font-bold
                                                 rounded-lg px-3 py-1.5">

                                        Stok Habis

                                    </span>

                                @endif

                            </div>

                            <!-- INFORMASI PRODUK -->

                            <div class="p-3.5 sm:p-5 flex-1 flex flex-col">

                                <!-- NAMA TOKO SELLER -->

                                <div class="flex items-center
                                            gap-1.5 text-[10px]
                                            sm:text-xs text-slate-500">

                                    <i data-lucide="store"
                                       class="w-3.5 h-3.5 shrink-0"></i>

                                    <span class="truncate">

                                        {{ $product->shop?->name ?? 'Toko tidak tersedia' }}

                                    </span>

                                </div>

                                <!-- NAMA PRODUK ASLI -->

                                <h3 class="mt-2.5 text-sm sm:text-base
                                           font-extrabold line-clamp-2
                                           leading-relaxed
                                           group-hover:text-navy-500
                                           transition">

                                    {{ $product->name }}

                                </h3>

                                <!-- DESKRIPSI ASLI -->

                                <p class="mt-2 text-[10px] sm:text-xs
                                          text-slate-500 line-clamp-2
                                          leading-relaxed">

                                    {{ $product->description }}

                                </p>

                                <!-- RATING ASLI -->

                                <div class="mt-3 flex flex-wrap
                                            items-center gap-1.5
                                            text-[10px] sm:text-xs">

                                    <i data-lucide="star"
                                       class="w-3.5 h-3.5
                                              text-amber-400
                                              fill-amber-400"></i>

                                    <span class="font-extrabold">

                                        {{ $averageRating ?? 'Baru' }}

                                    </span>

                                    @if($reviewCount > 0)

                                        <span class="text-slate-400">

                                            ({{ $reviewCount }} ulasan)

                                        </span>

                                    @endif

                                </div>

                                <!-- HARGA ASLI SELLER -->

                                <div class="mt-auto pt-4 flex
                                            items-center justify-between gap-2">

                                    <div>

                                        <span class="text-[10px]
                                                     text-slate-400">

                                            Harga

                                        </span>

                                        <p class="text-base sm:text-xl
                                                  font-extrabold
                                                  tracking-tight">

                                            {{ $displayPrice }}

                                        </p>

                                    </div>

                                    <span class="w-9 h-9 sm:w-11 sm:h-11
                                                 shrink-0 rounded-xl
                                                 bg-navy-900 text-white
                                                 flex items-center
                                                 justify-center
                                                 group-hover:bg-navy-600
                                                 transition">

                                        <i data-lucide="arrow-up-right"
                                           class="w-5 h-5"></i>

                                    </span>

                                </div>

                                <!-- LOKASI DAN STOK -->

                                <div class="mt-4 pt-3 border-t
                                            border-slate-100
                                            flex items-center
                                            justify-between gap-2">

                                    <div class="flex items-center gap-1
                                                min-w-0 text-[10px]
                                                text-slate-500">

                                        <i data-lucide="map-pin"
                                           class="w-3.5 h-3.5 shrink-0"></i>

                                        <span class="truncate">

                                            {{ $product->shop?->city ?? 'Toko Lokal' }}

                                        </span>

                                    </div>

                                    <span class="text-[10px]
                                                 font-bold text-navy-600
                                                 shrink-0">

                                        {{ $totalStock > 0
                                            ? 'Tersedia'
                                            : 'Habis' }}

                                    </span>

                                </div>

                            </div>

                        </a>

                    @endforeach

                </div>

                <!-- PAGINATION -->

                <div class="mt-10">

                    {{ $products->links() }}

                </div>

            @else

                <!-- PRODUK BELUM TERSEDIA -->

                <div class="bg-white rounded-3xl
                            border border-slate-200
                            p-10 sm:p-16 text-center">

                    <div class="mx-auto w-20 h-20
                                bg-navy-50 rounded-full
                                flex items-center justify-center">

                        <i data-lucide="search-x"
                           class="w-9 h-9 text-navy-500"></i>

                    </div>

                    <h3 class="mt-5 text-xl font-extrabold">

                        Menu belum ditemukan

                    </h3>

                    <p class="mt-2 text-sm text-slate-500
                              max-w-sm mx-auto">

                        @if(request('search') || request('category') || request('shop'))

                            Coba gunakan kata kunci lain atau jelajahi
                            kategori makanan yang tersedia.

                        @else

                            Belum ada produk aktif yang tersedia
                            dari toko seller.

                        @endif

                    </p>

                    <a href="{{ route('home') }}"
                       class="mt-6 inline-flex items-center gap-2
                              px-6 py-3 rounded-xl bg-navy-900
                              text-white text-sm font-bold
                              hover:bg-navy-700 transition">

                        Lihat Semua Menu

                        <i data-lucide="arrow-right"
                           class="w-4 h-4"></i>

                    </a>

                </div>

            @endif

        </section>

        <!-- ====================================== -->
        <!-- SELLER CTA -->
        <!-- ====================================== -->

        @guest

            <section class="relative overflow-hidden
                            bg-white border border-navy-100
                            rounded-3xl p-7 sm:p-10">

                <div class="absolute -right-16 -top-20
                            w-64 h-64 bg-navy-50 rounded-full"></div>

                <div class="relative flex flex-col md:flex-row
                            items-start md:items-center
                            justify-between gap-6">

                    <div class="flex items-start gap-4">

                        <div class="hidden sm:flex w-16 h-16
                                    shrink-0 rounded-2xl
                                    bg-navy-900 text-white
                                    items-center justify-center">

                            <i data-lucide="store"
                               class="w-8 h-8"></i>

                        </div>

                        <div>

                            <span class="text-[10px] font-extrabold
                                         tracking-widest uppercase
                                         text-navy-500">

                                Grow With Foodora

                            </span>

                            <h2 class="mt-2 text-xl sm:text-2xl
                                       font-extrabold">

                                Punya usaha makanan?

                            </h2>

                            <p class="mt-2 text-sm text-slate-500
                                      leading-relaxed max-w-xl">

                                Bergabung bersama Foodora Market dan
                                perkenalkan produk makananmu kepada
                                lebih banyak pelanggan.

                            </p>

                        </div>

                    </div>

                    <a href="{{ route('register') }}"
                       class="shrink-0 inline-flex items-center gap-3
                              rounded-xl px-6 py-4 bg-navy-900
                              text-white text-sm font-bold
                              hover:bg-navy-700 transition">

                        Daftar sebagai Penjual

                        <i data-lucide="arrow-up-right"
                           class="w-4 h-4"></i>

                    </a>

                </div>

            </section>

        @endguest

    </main>

    <!-- ====================================== -->
    <!-- FOOTER -->
    <!-- ====================================== -->

    <footer class="mt-16 bg-navy-950 text-white">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8
                    pt-12 pb-8">

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">

                <!-- BRAND -->

                <div class="col-span-2 lg:col-span-1">

                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-3">

                        <div class="w-11 h-11 rounded-xl
                                    bg-white text-navy-900
                                    flex items-center justify-center">

                            <i data-lucide="utensils-crossed"
                               class="w-6 h-6"></i>

                        </div>

                        <span class="text-xl font-extrabold">

                            Foodora.

                        </span>

                    </a>

                    <p class="mt-4 text-sm text-slate-400 leading-relaxed">

                        Marketplace makanan dan minuman yang
                        menghubungkan pencinta kuliner dengan
                        berbagai toko makanan lokal.

                    </p>

                </div>

                <!-- EXPLORE -->

                <div>

                    <h3 class="text-sm font-extrabold mb-4">

                        Jelajahi

                    </h3>

                    <div class="space-y-3 text-xs text-slate-400">

                        <a href="{{ route('home') }}"
                           class="block hover:text-white transition">

                            Beranda

                        </a>

                        <a href="#kategori"
                           class="block hover:text-white transition">

                            Kategori Makanan

                        </a>

                        <a href="#katalog"
                           class="block hover:text-white transition">

                            Semua Menu

                        </a>

                        <a href="{{ route('cart.index') }}"
                           class="block hover:text-white transition">

                            Keranjang

                        </a>

                    </div>

                </div>

                <!-- ACCOUNT -->

                <div>

                    <h3 class="text-sm font-extrabold mb-4">

                        Akun

                    </h3>

                    <div class="space-y-3 text-xs text-slate-400">

                        @auth

                            <a href="{{ route('dashboard') }}"
                               class="block hover:text-white transition">

                                Dashboard

                            </a>

                            @if(Auth::user()->hasRole('vendor'))

                                <a href="{{ route('vendor.products.index') }}"
                                   class="block hover:text-white transition">

                                    Seller Center

                                </a>

                            @endif

                        @else

                            <a href="{{ route('login') }}"
                               class="block hover:text-white transition">

                                Masuk

                            </a>

                            <a href="{{ route('register') }}"
                               class="block hover:text-white transition">

                                Buat Akun

                            </a>

                            <a href="{{ route('register') }}"
                               class="block hover:text-white transition">

                                Daftar Penjual

                            </a>

                        @endauth

                    </div>

                </div>

                <!-- PAYMENT -->

                <div class="col-span-2 lg:col-span-1">

                    <h3 class="text-sm font-extrabold mb-4">

                        Metode Pembayaran

                    </h3>

                    <div class="flex flex-wrap gap-2">

                        <span class="px-3 py-2 rounded-lg
                                     bg-white/10 border border-white/10
                                     text-xs font-bold">

                            COD

                        </span>

                        <span class="px-3 py-2 rounded-lg
                                     bg-white/10 border border-white/10
                                     text-xs font-bold">

                            Midtrans

                        </span>

                    </div>

                    <p class="mt-4 text-xs text-slate-400 leading-relaxed">

                        Pilihan pembayaran mengikuti metode
                        yang tersedia pada saat checkout.

                    </p>

                </div>

            </div>

            <div class="mt-10 pt-6 border-t border-white/10
                        flex flex-col sm:flex-row
                        items-center justify-between gap-3">

                <p class="text-xs text-slate-400">

                    © {{ date('Y') }} Foodora Market.
                    All rights reserved.

                </p>

                <p class="text-xs text-slate-400
                          flex items-center gap-2">

                    <i data-lucide="heart"
                       class="w-3.5 h-3.5"></i>

                    Made for food lovers.

                </p>

            </div>

        </div>

    </footer>

    <!-- ====================================== -->
    <!-- BACK TO TOP -->
    <!-- ====================================== -->

    <button type="button"
            x-data="{ visible: false }"
            @scroll.window="visible = window.scrollY > 500"
            x-show="visible"
            x-transition
            x-cloak
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            aria-label="Kembali ke atas"
            class="fixed bottom-6 right-6 z-40
                   w-12 h-12 rounded-2xl
                   bg-navy-900 text-white
                   shadow-xl flex items-center
                   justify-center hover:bg-navy-700 transition">

        <i data-lucide="arrow-up"
           class="w-5 h-5"></i>

    </button>

    <!-- ====================================== -->
    <!-- JAVASCRIPT -->
    <!-- ====================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            if (window.lucide) {

                lucide.createIcons();

            }

        });
    </script>

</body>
</html>