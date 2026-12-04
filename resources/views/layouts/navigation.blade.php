<nav x-data="{ open: false, profileOpen: false }"
     class="sticky top-0 z-50 bg-white/95 backdrop-blur-xl border-b border-slate-200">

    @php
        $navUser = Auth::user();

        $cartCount = $navUser
            ? $navUser->carts()->sum('quantity')
            : 0;

        $navLinks = [
            [
                'label' => 'Dashboard',
                'route' => 'dashboard',
                'active' => 'dashboard',
                'icon' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'
            ],
            [
                'label' => 'Jelajahi Menu',
                'route' => 'home',
                'active' => 'home',
                'icon' => 'M3 2v7a3 3 0 003 3h2a3 3 0 003-3V2 M7 2v20 M21 2c-4 0-6 4-6 8v3h6 M21 2v20'
            ]
        ];

        if ($navUser && $navUser->hasRole('customer')) {
            $navLinks[] = [
                'label' => 'Pesanan Saya',
                'route' => 'orders.index',
                'active' => 'orders.*',
                'icon' => 'M6 3h12v18l-3-2-3 2-3-2-3 2V3z M9 8h6 M9 12h6'
            ];
        }

        if ($navUser && $navUser->hasRole('vendor')) {

            $navLinks[] = [
                'label' => 'Produk Toko',
                'route' => 'vendor.products.index',
                'active' => 'vendor.products.*',
                'icon' => 'M3 7l9-4 9 4v10l-9 4-9-4V7z M3 7l9 5 9-5 M12 12v9'
            ];

            $navLinks[] = [
                'label' => 'Pesanan Masuk',
                'route' => 'vendor.orders.index',
                'active' => 'vendor.orders.*',
                'icon' => 'M4 4h16v16H4z M4 14h5l2 3h2l2-3h5'
            ];
        }
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="min-h-[80px] flex items-center justify-between gap-6">

            <!-- Logo -->
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 shrink-0">

                <div class="w-11 h-11 bg-navy-900 rounded-2xl flex items-center justify-center text-white shadow-navy">

                    <svg class="w-6 h-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 2v7a3 3 0 003 3h2a3 3 0 003-3V2 M7 2v20 M21 2c-4 0-6 4-6 8v3h6 M21 2v20"/>
                    </svg>

                </div>

                <div>
                    <div class="text-xl font-extrabold tracking-tight text-navy-900">
                        Foodora<span class="text-navy-500">.</span>
                    </div>

                    <div class="text-[9px] tracking-[0.22em] font-bold text-slate-400 uppercase">
                        Food Marketplace
                    </div>
                </div>

            </a>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-1">

                @foreach ($navLinks as $link)

                    <a href="{{ route($link['route']) }}"
                       class="flex items-center gap-2 px-4 py-3 rounded-xl text-xs font-bold transition
                       {{ request()->routeIs($link['active'])
                           ? 'bg-navy-900 text-white'
                           : 'text-slate-500 hover:bg-navy-50 hover:text-navy-900' }}">

                        <svg class="w-4 h-4" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.7"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="{{ $link['icon'] }}"/>
                        </svg>

                        {{ $link['label'] }}

                    </a>

                @endforeach

            </div>

            <!-- Right Menu -->
            <div class="flex items-center gap-3">

                @auth

                    <a href="{{ route('cart.index') }}"
                       title="Keranjang makanan"
                       class="relative w-11 h-11 rounded-xl border border-slate-200 flex items-center justify-center text-navy-900 hover:bg-navy-50 transition">

                        <svg class="w-5 h-5" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 3h2l2.5 12h11L22 6H6 M9 21h.01 M18 21h.01"/>
                            <circle cx="9" cy="20" r="1"/>
                            <circle cx="18" cy="20" r="1"/>
                        </svg>

                        @if ($cartCount > 0)
                            <span class="absolute -top-2 -right-2 min-w-[20px] h-5 px-1 bg-navy-900 text-white border-2 border-white rounded-full text-[10px] font-bold flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif

                    </a>

                    <!-- Profile -->
                    <div class="relative hidden sm:block"
                         @click.outside="profileOpen = false"
                         @keydown.escape.window="profileOpen = false">

                        <button type="button"
                                @click="profileOpen = !profileOpen"
                                :aria-expanded="profileOpen"
                                class="flex items-center gap-3 p-1.5 pr-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition">

                            <div class="w-9 h-9 rounded-lg bg-navy-900 text-white flex items-center justify-center font-extrabold">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($navUser->name, 0, 1)) }}
                            </div>

                            <div class="hidden xl:block text-left">
                                <div class="text-xs font-extrabold max-w-[120px] truncate">
                                    {{ $navUser->name }}
                                </div>

                                <div class="text-[10px] text-slate-400">
                                    {{ $navUser->hasRole('admin') ? 'Administrator' : ($navUser->hasRole('vendor') ? 'Seller' : 'Pelanggan') }}
                                </div>
                            </div>

                            <svg class="w-4 h-4 text-slate-400"
                                 fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-width="2" d="m6 9 6 6 6-6"/>
                            </svg>

                        </button>

                        <div x-show="profileOpen"
                             x-cloak
                             x-transition
                             class="absolute right-0 top-full mt-3 w-64 bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden">

                            <div class="p-4 bg-navy-50 border-b border-slate-100">

                                <div class="font-bold text-sm truncate">
                                    {{ $navUser->name }}
                                </div>

                                <div class="text-xs text-slate-500 truncate mt-1">
                                    {{ $navUser->email }}
                                </div>

                            </div>

                            <div class="p-2 space-y-1">

                                <a href="{{ route('profile.edit') }}"
                                   class="block px-4 py-3 rounded-xl text-xs font-semibold hover:bg-navy-50">
                                    Profil & Buku Alamat
                                </a>

                                @if ($navUser->hasRole('customer'))
                                    <a href="{{ route('orders.index') }}"
                                       class="block px-4 py-3 rounded-xl text-xs font-semibold hover:bg-navy-50">
                                        Riwayat Pesanan
                                    </a>
                                @endif

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit"
                                            class="w-full text-left px-4 py-3 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50">
                                        Keluar Akun
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @else

                    <a href="{{ route('login') }}"
                       class="text-sm font-bold text-navy-900">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="foodora-button px-4 py-3 text-xs">
                        Daftar
                    </a>

                @endauth

                <!-- Mobile Menu -->
                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden w-11 h-11 rounded-xl border border-slate-200 flex items-center justify-center">

                    <svg class="w-6 h-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">

                        <path x-show="!open"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              d="M4 6h16 M4 12h16 M4 18h16"/>

                        <path x-show="open"
                              x-cloak
                              stroke-width="1.8"
                              stroke-linecap="round"
                              d="M6 6l12 12 M18 6L6 18"/>

                    </svg>

                </button>

            </div>

        </div>

    </div>

    <!-- Mobile Navigation -->
    <div x-show="open"
         x-cloak
         x-transition
         class="lg:hidden border-t border-slate-100 bg-white p-4 space-y-2">

        @foreach ($navLinks as $link)

            <a href="{{ route($link['route']) }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold
               {{ request()->routeIs($link['active'])
                    ? 'bg-navy-900 text-white'
                    : 'text-slate-600 hover:bg-navy-50' }}">

                <svg class="w-5 h-5" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.7"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="{{ $link['icon'] }}"/>
                </svg>

                {{ $link['label'] }}

            </a>

        @endforeach

        @auth

            <a href="{{ route('cart.index') }}"
               class="block px-4 py-3 text-sm font-bold rounded-xl hover:bg-navy-50">
                Keranjang Makanan ({{ $cartCount }})
            </a>

            <a href="{{ route('profile.edit') }}"
               class="block px-4 py-3 text-sm font-bold rounded-xl hover:bg-navy-50">
                Profil & Buku Alamat
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full text-left px-4 py-3 rounded-xl text-sm font-bold text-rose-600 hover:bg-rose-50">
                    Keluar Akun
                </button>
            </form>

        @endauth

    </div>

</nav>