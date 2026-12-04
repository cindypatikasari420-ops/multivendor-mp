<x-app-layout>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Header --}}

        <section class="bg-gradient-to-br from-[#0b1930] to-[#243f63] rounded-[28px] p-8 sm:p-10 text-white mb-8">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">

                <div>

                    <p class="text-xs tracking-[3px] font-bold text-slate-300">

                        FOODORA ADMINISTRATOR

                    </p>

                    <h1 class="text-3xl sm:text-4xl font-extrabold mt-4">

                        Kelola Toko Seller

                    </h1>

                    <p class="text-sm text-slate-300 leading-7 mt-3">

                        Pantau toko yang terdaftar dan
                        kelola ketersediaan toko di Foodora Market.

                        Toko baru dapat aktif otomatis
                        setelah verifikasi email dan
                        informasi toko dilengkapi.

                    </p>

                </div>

                <div class="w-20 h-20 rounded-3xl bg-white/10 border border-white/10 flex items-center justify-center shrink-0">

                    <svg class="w-10 h-10"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 9l2-6h14l2 6M3 9v2a3 3 0 006 0 3 3 0 006 0 3 3 0 006 0V9H3M5 14v7h14v-7M10 21v-6h4v6"/>

                    </svg>

                </div>

            </div>

        </section>

        {{-- Notifikasi --}}

        @if(session('success'))

            <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-2xl px-5 py-4 mb-6 text-sm font-semibold">

                {{ session('success') }}

            </div>

        @endif

        @if(session('error'))

            <div class="bg-red-50 text-red-700 border border-red-200 rounded-2xl px-5 py-4 mb-6 text-sm font-semibold">

                {{ session('error') }}

            </div>

        @endif

        {{-- Statistik --}}

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

            <div class="bg-white border border-slate-200 rounded-3xl p-6">

                <p class="text-sm text-slate-500 font-medium">

                    Total Toko

                </p>

                <h2 class="text-4xl font-extrabold text-[#0b1930] mt-4">

                    {{ $totalShops }}

                </h2>

            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-6">

                <p class="text-sm text-slate-500 font-medium">

                    Toko Aktif

                </p>

                <h2 class="text-4xl font-extrabold text-[#0b1930] mt-4">

                    {{ $activeShops }}

                </h2>

            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-6">

                <p class="text-sm text-slate-500 font-medium">

                    Belum Aktif

                </p>

                <h2 class="text-4xl font-extrabold text-[#0b1930] mt-4">

                    {{ $pendingShops }}

                </h2>

            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-6">

                <p class="text-sm text-slate-500 font-medium">

                    Dinonaktifkan Admin

                </p>

                <h2 class="text-4xl font-extrabold text-[#0b1930] mt-4">

                    {{ $suspendedShops }}

                </h2>

            </div>

        </div>

        {{-- Daftar Toko --}}

        <section class="bg-white border border-slate-200 rounded-3xl overflow-hidden">

            <div class="p-6 border-b border-slate-100">

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">

                    <div>

                        <h2 class="text-xl font-extrabold text-[#0b1930]">

                            Daftar Toko Seller

                        </h2>

                        <p class="text-sm text-slate-500 mt-2">

                            Kelola toko dan pantau verifikasi
                            email pemilik toko.

                        </p>

                    </div>

                    <form method="GET"
                          action="{{ route('admin.shops.index') }}"
                          class="flex flex-wrap gap-3">

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari toko atau seller..."
                               class="border border-slate-200 rounded-xl px-4 py-3 text-sm w-full sm:w-52">

                        <select name="status"
                                class="border border-slate-200 rounded-xl px-4 py-3 text-sm bg-white">

                            <option value="">

                                Semua Status

                            </option>

                            <option value="active"
                                @selected(request('status') === 'active')>

                                Aktif

                            </option>

                            <option value="pending"
                                @selected(request('status') === 'pending')>

                                Belum Aktif

                            </option>

                            <option value="suspended"
                                @selected(request('status') === 'suspended')>

                                Dinonaktifkan

                            </option>

                        </select>

                        <button type="submit"
                                class="bg-[#0b1930] text-white rounded-xl px-5 py-3 text-sm font-bold">

                            Cari

                        </button>

                        <a href="{{ route('admin.shops.index') }}"
                           class="border border-slate-200 rounded-xl px-5 py-3 text-sm font-bold">

                            Reset

                        </a>

                    </form>

                </div>

            </div>

            {{-- Tabel --}}

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1000px] text-left">

                    <thead class="bg-slate-50">

                        <tr class="text-xs uppercase text-slate-500 font-bold">

                            <th class="px-6 py-5">

                                Nama Toko

                            </th>

                            <th class="px-6 py-5">

                                Pemilik

                            </th>

                            <th class="px-6 py-5">

                                Kota

                            </th>

                            <th class="px-6 py-5">

                                Produk

                            </th>

                            <th class="px-6 py-5">

                                Verifikasi Email

                            </th>

                            <th class="px-6 py-5">

                                Status Toko

                            </th>

                            <th class="px-6 py-5">

                                Tindakan

                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($shops as $shop)

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-5">

                                    <div class="flex items-center gap-3">

                                        <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center overflow-hidden shrink-0">

                                            @if($shop->logo)

                                                <img src="{{ asset('storage/' . $shop->logo) }}"
                                                     alt="{{ $shop->name }}"
                                                     class="w-full h-full object-cover">

                                            @else

                                                <span class="font-extrabold text-lg">

                                                    {{ strtoupper(substr($shop->name, 0, 1)) }}

                                                </span>

                                            @endif

                                        </div>

                                        <div>

                                            <p class="font-bold text-sm">

                                                {{ $shop->name }}

                                            </p>

                                            <p class="text-xs text-slate-400 mt-1">

                                                {{ $shop->slug }}

                                            </p>

                                        </div>

                                    </div>

                                </td>

                                <td class="px-6 py-5">

                                    <p class="font-semibold text-sm">

                                        {{ $shop->user?->name ?? '-' }}

                                    </p>

                                    <p class="text-xs text-slate-500 mt-1">

                                        {{ $shop->user?->email ?? '-' }}

                                    </p>

                                </td>

                                <td class="px-6 py-5 text-sm">

                                    {{ $shop->city ?? '-' }}

                                </td>

                                <td class="px-6 py-5 text-sm font-semibold">

                                    {{ $shop->products_count }} produk

                                </td>

                                <td class="px-6 py-5">

                                    @if($shop->user?->hasVerifiedEmail())

                                        <span class="inline-flex bg-emerald-50 text-emerald-700 rounded-full px-3 py-2 text-xs font-bold">

                                            Terverifikasi

                                        </span>

                                    @else

                                        <span class="inline-flex bg-amber-50 text-amber-700 rounded-full px-3 py-2 text-xs font-bold">

                                            Belum Verifikasi

                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-5">

                                    @if($shop->is_suspended)

                                        <span class="inline-flex bg-red-50 text-red-700 rounded-full px-3 py-2 text-xs font-bold">

                                            Dinonaktifkan

                                        </span>

                                    @elseif($shop->is_active)

                                        <span class="inline-flex bg-emerald-50 text-emerald-700 rounded-full px-3 py-2 text-xs font-bold">

                                            Aktif

                                        </span>

                                    @else

                                        <span class="inline-flex bg-amber-50 text-amber-700 rounded-full px-3 py-2 text-xs font-bold">

                                            Belum Aktif

                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-5">

                                    @if($shop->is_suspended)

                                        @if($shop->user?->hasVerifiedEmail())

                                            <form method="POST"
                                                  action="{{ route('admin.shops.approve', ['shop' => $shop->id]) }}"
                                                  onsubmit="return confirm('Aktifkan kembali toko ini?')">

                                                @csrf

                                                @method('PATCH')

                                                <button type="submit"
                                                        class="bg-[#0b1930] text-white rounded-xl px-4 py-3 text-xs font-bold">

                                                    Aktifkan Kembali

                                                </button>

                                            </form>

                                        @else

                                            <span class="text-xs text-slate-400">

                                                Email belum diverifikasi

                                            </span>

                                        @endif

                                    @elseif($shop->is_active)

                                        <form method="POST"
                                              action="{{ route('admin.shops.deactivate', ['shop' => $shop->id]) }}"
                                              onsubmit="return confirm('Nonaktifkan toko ini? Produk toko tidak dapat dipesan oleh pelanggan.')">

                                            @csrf

                                            @method('PATCH')

                                            <button type="submit"
                                                    class="bg-red-50 text-red-700 hover:bg-red-100 rounded-xl px-4 py-3 text-xs font-bold">

                                                Nonaktifkan

                                            </button>

                                        </form>

                                    @else

                                        <span class="text-xs text-slate-500">

                                            @if(!$shop->user?->hasVerifiedEmail())

                                                Menunggu verifikasi email

                                            @else

                                                Menunggu kelengkapan toko
                                                atau aktivasi otomatis

                                            @endif

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center py-16">

                                    <h3 class="font-bold text-lg">

                                        Toko belum ditemukan

                                    </h3>

                                    <p class="text-sm text-slate-400 mt-2">

                                        Tidak ada toko yang sesuai
                                        dengan pencarian.

                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}

            <div class="p-6 border-t border-slate-100">

                {{ $shops->links() }}

            </div>

        </section>

    </div>

</x-app-layout>