<x-app-layout>

    <style>
        .seller-center {
            --navy: #0b192e;
            --navy-hover: #203858;
            --border: #e2e8f0;
            color: var(--navy);
        }

        .seller-center .seller-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #ffffff;
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s ease;
            cursor: pointer;
        }

        .seller-center .seller-btn:hover {
            background: #edf2f7;
            border-color: #94a3b8;
            transform: translateY(-1px);
        }

        .seller-center .seller-primary {
            background: var(--navy);
            color: #ffffff;
            border-color: var(--navy);
        }

        .seller-center .seller-primary:hover {
            background: var(--navy-hover);
            color: #ffffff;
        }

        .seller-center .seller-icon {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .seller-center .seller-hero {
            background: linear-gradient(
                120deg,
                #0b192e,
                #1e3556
            );
            position: relative;
            overflow: hidden;
        }

        .seller-center .seller-hero::after {
            content: '';
            position: absolute;
            right: -100px;
            top: -180px;
            width: 400px;
            height: 400px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 50%;
            pointer-events: none;
        }
    </style>

    <div class="seller-center py-8 md:py-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- HEADER SELLER CENTER --}}
            <div class="seller-hero rounded-3xl p-6 md:p-9 text-white shadow-lg">

                <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                    <div class="flex items-center gap-5">

                        <div class="w-16 h-16 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center shrink-0">

                            <svg class="w-8 h-8"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.6"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M3 9l2-6h14l2 6M3 9h18M3 9v2a3 3 0 006 0 3 3 0 006 0 3 3 0 006 0V9M5 14v7h14v-7M9 21v-6h6v6"/>

                            </svg>

                        </div>

                        <div>

                            <p class="text-xs font-bold tracking-widest text-slate-300 uppercase">
                                Foodora Seller Center
                            </p>

                            <h1 class="text-2xl md:text-3xl font-extrabold mt-2">
                                {{ $shop->name }}
                            </h1>

                            <p class="text-sm text-slate-300 mt-2">
                                Kelola menu kuliner dan kembangkan bisnis tokomu.
                            </p>

                        </div>

                    </div>

                    <a href="{{ route('vendor.products.create') }}"
                       class="seller-btn">

                        <svg class="seller-icon"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  d="M12 5v14M5 12h14"/>

                        </svg>

                        Tambah Produk Baru

                    </a>

                </div>

            </div>

            {{-- NOTIFIKASI --}}
            @if (session('status'))

                <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 rounded-2xl text-sm font-semibold shadow-sm">

                    <svg class="w-6 h-6 shrink-0"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         viewBox="0 0 24 24">

                        <circle cx="12"
                                cy="12"
                                r="9"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M8 12l3 3 5-6"/>

                    </svg>

                    {{ session('status') }}

                </div>

            @endif

            {{-- MENU SELLER --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- CHAT PEMBELI --}}
                <a href="{{ route('vendor.chats.index') }}"
                   class="group bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

                    <div class="w-11 h-11 bg-slate-100 rounded-xl flex items-center justify-center mb-4">

                        <svg class="w-6 h-6"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M21 11.5a8.5 8.5 0 01-8.5 8.5H4l2-4a8.5 8.5 0 1115-4.5z"/>

                        </svg>

                    </div>

                    <h3 class="font-bold text-sm">
                        Chat Pembeli
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Balas pesan pelanggan.
                    </p>

                </a>

                {{-- BANTUAN ADMIN --}}
                <a href="{{ route('chats.admin-support') }}"
                   class="group bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

                    <div class="w-11 h-11 bg-slate-100 rounded-xl flex items-center justify-center mb-4">

                        <svg class="w-6 h-6"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 14v-2a9 9 0 0118 0v2M3 13h4v7H5a2 2 0 01-2-2zM21 13h-4v7h2a2 2 0 002-2z"/>

                        </svg>

                    </div>

                    <h3 class="font-bold text-sm">
                        Keluh Kesah Admin
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Hubungi bantuan Foodora.
                    </p>

                </a>

                {{-- METODE PEMBAYARAN --}}
                <a href="{{ route('vendor.payment-settings.edit') }}"
                   class="group bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

                    <div class="w-11 h-11 bg-slate-100 rounded-xl flex items-center justify-center mb-4">

                        <svg class="w-6 h-6"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             viewBox="0 0 24 24">

                            <rect x="3"
                                  y="5"
                                  width="18"
                                  height="14"
                                  rx="3"/>

                            <path d="M3 10h18M7 15h4"/>

                        </svg>

                    </div>

                    <h3 class="font-bold text-sm">
                        Metode Pembayaran
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Atur pembayaran tokomu.
                    </p>

                </a>

                {{-- PESANAN MASUK --}}
                <a href="{{ route('vendor.orders.index') }}"
                   class="group bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

                    <div class="w-11 h-11 bg-slate-100 rounded-xl flex items-center justify-center mb-4">

                        <svg class="w-6 h-6"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M4 7l8-4 8 4v10l-8 4-8-4zM4 7l8 4 8-4M12 11v10"/>

                        </svg>

                    </div>

                    <h3 class="font-bold text-sm">
                        Pesanan Masuk
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Kelola pesanan pelanggan.
                    </p>

                </a>

            </div>

            {{-- DAFTAR PRODUK --}}
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>

                        <div class="flex items-center gap-3">

                            <h2 class="text-xl font-extrabold">
                                Produk Toko
                            </h2>

                            <span class="px-3 py-1 bg-slate-100 rounded-full text-xs font-bold">

                                {{ $products->total() }} Produk

                            </span>

                        </div>

                        <p class="text-sm text-slate-500 mt-1">
                            Kelola harga, stok, dan varian menu kulinermu.
                        </p>

                    </div>

                    <a href="{{ route('vendor.products.create') }}"
                       class="seller-btn seller-primary">

                        <span class="text-lg leading-none">
                            +
                        </span>

                        Tambah Produk

                    </a>

                </div>

                @if ($products->isNotEmpty())

                    <div class="overflow-x-auto">

                        <table class="min-w-full text-sm">

                            <thead class="bg-slate-50 border-y border-slate-200">

                                <tr class="text-xs uppercase tracking-wide">

                                    <th class="px-6 py-4 text-left">
                                        Produk
                                    </th>

                                    <th class="px-6 py-4 text-left">
                                        Kategori
                                    </th>

                                    <th class="px-6 py-4 text-left">
                                        Harga & Varian
                                    </th>

                                    <th class="px-6 py-4 text-left">
                                        Stok
                                    </th>

                                    <th class="px-6 py-4 text-right">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @foreach ($products as $product)

                                    <tr class="hover:bg-slate-50 transition">

                                        {{-- INFORMASI PRODUK --}}
                                        <td class="px-6 py-5">

                                            <div class="flex items-center gap-4">

                                                <div class="w-16 h-16 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">

                                                    @if ($product->image)

                                                        <img
                                                            src="{{ asset('storage/' . $product->image) }}"
                                                            alt="{{ $product->name }}"
                                                            class="w-full h-full object-cover"
                                                        >

                                                    @else

                                                        <div class="w-full h-full flex items-center justify-center">

                                                            <svg class="w-7 h-7 text-slate-400"
                                                                 fill="none"
                                                                 stroke="currentColor"
                                                                 stroke-width="1.5"
                                                                 viewBox="0 0 24 24">

                                                                <rect x="3"
                                                                      y="3"
                                                                      width="18"
                                                                      height="18"
                                                                      rx="3"/>

                                                                <circle cx="8"
                                                                        cy="8"
                                                                        r="2"/>

                                                                <path d="M3 17l5-5 4 4 4-6 5 7"/>

                                                            </svg>

                                                        </div>

                                                    @endif

                                                </div>

                                                <div>

                                                    {{-- PERBAIKAN LINK DETAIL PRODUK --}}
                                                    {{-- Menggunakan slug produk asli dari database --}}
                                                    {{-- Parameter sesuai dengan route products.show --}}

                                                    @if (
                                                        filled($product->slug)
                                                        && $product->is_active
                                                        && $shop->is_active
                                                    )

                                                        <a href="{{ route('products.show', ['product' => $product->slug]) }}"
                                                           class="font-bold hover:underline">

                                                            {{ $product->name }}

                                                        </a>

                                                    @else

                                                        <span class="font-bold">

                                                            {{ $product->name }}

                                                        </span>

                                                    @endif

                                                    {{-- BERAT PRODUK --}}
                                                    <p class="text-xs text-slate-500 mt-1">

                                                        {{ $product->weight }}
                                                        {{ $product->weight_unit }}

                                                    </p>

                                                    {{-- STATUS PRODUK --}}
                                                    <p class="text-xs text-slate-500 mt-1">

                                                        {{ $product->is_active ? 'Ditayangkan' : 'Tidak ditayangkan' }}

                                                    </p>

                                                </div>

                                            </div>

                                        </td>

                                        {{-- KATEGORI PRODUK --}}
                                        <td class="px-6 py-5">

                                            <span class="px-3 py-1.5 bg-slate-100 rounded-lg text-xs font-semibold">

                                                {{ $product->category?->name ?? 'Tanpa kategori' }}

                                            </span>

                                        </td>

                                        {{-- HARGA DAN VARIAN --}}
                                        <td class="px-6 py-5">

                                            <p class="font-extrabold whitespace-nowrap">

                                                Rp {{ number_format($product->price, 0, ',', '.') }}

                                            </p>

                                            @if ($product->variants->isNotEmpty())

                                                <p class="text-xs text-slate-500 mt-1">

                                                    {{ $product->variants->count() }} Varian tersedia

                                                </p>

                                            @endif

                                        </td>

                                        {{-- STOK PRODUK --}}
                                        <td class="px-6 py-5">

                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold {{ $product->stock > 0 ? 'bg-slate-100 text-slate-800' : 'bg-slate-900 text-white' }}">

                                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>

                                                {{ $product->stock > 0 ? $product->stock . ' pcs' : 'Stok habis' }}

                                            </span>

                                        </td>

                                        {{-- AKSI PRODUK --}}
                                        <td class="px-6 py-5">

                                            <div class="flex items-center justify-end gap-2">

                                                {{-- EDIT PRODUK --}}
                                                <a href="{{ route('vendor.products.edit', $product) }}"
                                                   class="seller-btn">

                                                    Edit

                                                </a>

                                                {{-- HAPUS PRODUK --}}
                                                <form action="{{ route('vendor.products.destroy', $product) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                                    @csrf

                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="seller-btn seller-primary">

                                                        Hapus

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    {{-- TAMPILAN PRODUK KOSONG --}}
                    <div class="border-t border-slate-100 py-16 px-6 text-center">

                        <div class="w-24 h-24 mx-auto bg-slate-100 rounded-3xl flex items-center justify-center">

                            <svg class="w-12 h-12"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.4"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M4 7l8-4 8 4v10l-8 4-8-4zM4 7l8 4 8-4M12 11v10M8 5l8 4"/>

                            </svg>

                        </div>

                        <h3 class="text-xl font-extrabold mt-6">

                            Belum Ada Produk

                        </h3>

                        <p class="text-sm text-slate-500 max-w-sm mx-auto mt-2 leading-relaxed">

                            Tambahkan menu makanan atau minuman pertamamu dan mulai berjualan bersama Foodora Market.

                        </p>

                        <div class="mt-6">

                            <a href="{{ route('vendor.products.create') }}"
                               class="seller-btn seller-primary">

                                + Tambah Produk Pertama

                            </a>

                        </div>

                    </div>

                @endif

                {{-- PAGINATION PRODUK --}}
                @if ($products->hasPages())

                    <div class="px-6 py-5 border-t border-slate-100">

                        {{ $products->links() }}

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>