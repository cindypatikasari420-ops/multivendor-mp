<x-app-layout>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-9 space-y-7">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">

            <a href="{{ route('home') }}"
               class="hover:text-navy-900">

                Beranda

            </a>

            <span>/</span>

            <span class="text-navy-900">
                Keranjang Makanan
            </span>

        </div>

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

            <div>

                <div class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-navy-500">

                    Your Shopping Bag

                </div>

                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight mt-2">

                    Keranjang Makanan

                </h1>

                <p class="text-sm text-slate-500 mt-3">

                    Siapkan makanan favoritmu sebelum melanjutkan pembayaran.

                </p>

            </div>

            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-5 py-3 text-xs font-bold hover:bg-navy-50 transition">

                ← Lanjut Belanja

            </a>

        </div>

        <!-- Notifikasi -->
        @if (session('success'))

            <div class="bg-navy-50 border border-navy-200 rounded-2xl p-4 text-sm font-semibold text-navy-900">

                {{ session('success') }}

            </div>

        @endif

        @if (session('error'))

            <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-sm font-semibold text-rose-700">

                {{ session('error') }}

            </div>

        @endif

        @if ($errors->any())

            <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-sm text-rose-700">

                @foreach ($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif

        @php
            $quantityTotal = $cartItems->sum('quantity');

            $hasStockProblem = $cartItems->contains(function ($item) {
                return $item->quantity > $item->available_stock
                    || !$item->product->is_active
                    || $item->product->shop->status !== 'active';
            });
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

            <!-- Daftar Keranjang -->
            <div class="lg:col-span-8 space-y-5">

                @if ($cartItems->isEmpty())

                    <div class="foodora-card p-10 md:p-20 text-center">

                        <div class="relative w-28 h-28 mx-auto rounded-full bg-navy-50 flex items-center justify-center">

                            <svg class="w-14 h-14 text-navy-800"
                                 fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-width="1.3"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M3 8h18l-2 13H5L3 8z M8 9V6a4 4 0 018 0v3"/>

                            </svg>

                            <div class="absolute -right-1 -bottom-1 w-9 h-9 bg-navy-900 border-4 border-white rounded-full text-white flex items-center justify-center text-xs font-bold">

                                0

                            </div>

                        </div>

                        <h2 class="text-xl md:text-2xl font-extrabold mt-7">

                            Keranjang masih kosong

                        </h2>

                        <p class="text-sm text-slate-500 leading-relaxed max-w-sm mx-auto mt-3">

                            Ada banyak makanan lezat yang menunggumu.
                            Temukan menu favorit dari berbagai toko Foodora.

                        </p>

                        <a href="{{ route('home') }}"
                           class="inline-flex items-center gap-3 foodora-button px-6 py-4 text-xs mt-7">

                            Jelajahi Menu Makanan →

                        </a>

                    </div>

                @else

                    <div class="flex items-center justify-between">

                        <h2 class="text-sm font-extrabold">

                            Daftar Makanan

                        </h2>

                        <span class="text-xs text-slate-500">

                            {{ $quantityTotal }} item

                        </span>

                    </div>

                    @foreach ($groupedCarts as $shopId => $items)

                        @php
                            $shop = $items->first()->product->shop;

                            $shopSubtotal = $items->sum(
                                fn ($item) => $item->unit_price * $item->quantity
                            );
                        @endphp

                        <section class="foodora-card overflow-hidden">

                            <!-- Informasi Toko -->
                            <div class="bg-navy-50/70 px-5 sm:px-6 py-5 border-b border-slate-200 flex items-center gap-3">

                                <div class="w-11 h-11 bg-white border border-navy-100 rounded-xl flex items-center justify-center">

                                    <svg class="w-6 h-6 text-navy-900"
                                         fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path stroke-width="1.6"
                                              stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M3 9l2-6h14l2 6 M4 10v11h16V10 M9 21v-7h6v7"/>

                                    </svg>

                                </div>

                                <div>

                                    <div class="font-extrabold text-sm">

                                        {{ $shop->name }}

                                    </div>

                                    <div class="text-xs text-slate-500 mt-1">

                                        {{ $shop->city }}

                                    </div>

                                </div>

                            </div>

                            <!-- Item Makanan -->
                            <div class="divide-y divide-slate-100">

                                @foreach ($items as $item)

                                    <div class="p-5 sm:p-6 space-y-4">

                                        <div class="flex gap-4">

                                            <a href="{{ route('products.show', $item->product->slug) }}"
                                               class="w-24 h-24 sm:w-28 sm:h-28 shrink-0 rounded-2xl overflow-hidden bg-navy-50">

                                                @if ($item->product->image)

                                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                                         alt="{{ $item->product->name }}"
                                                         class="w-full h-full object-cover">

                                                @else

                                                    <div class="w-full h-full flex items-center justify-center text-navy-400">

                                                        <svg class="w-10 h-10"
                                                             fill="none" stroke="currentColor"
                                                             viewBox="0 0 24 24">

                                                            <path stroke-width="1.3"
                                                                  stroke-linecap="round"
                                                                  d="M3 2v7a3 3 0 003 3h2a3 3 0 003-3V2 M7 2v20 M21 2c-4 0-6 4-6 8v3h6 M21 2v20"/>

                                                        </svg>

                                                    </div>

                                                @endif

                                            </a>

                                            <div class="flex-1 min-w-0">

                                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">

                                                    {{ $item->product->category->name ?? 'Makanan' }}

                                                </div>

                                                <a href="{{ route('products.show', $item->product->slug) }}"
                                                   class="block font-extrabold text-sm md:text-base mt-1 hover:text-navy-500">

                                                    {{ $item->product->name }}

                                                </a>

                                                @if ($item->variant)

                                                    <div class="inline-block px-2.5 py-1 mt-2 rounded-lg bg-navy-50 text-xs text-navy-700 font-semibold">

                                                        {{ $item->variant->label }}

                                                    </div>

                                                @endif

                                                <div class="font-extrabold text-navy-900 mt-2">

                                                    Rp{{ number_format($item->unit_price, 0, ',', '.') }}

                                                </div>

                                                <p class="text-xs text-slate-400 mt-1">

                                                    Stok tersedia: {{ $item->available_stock }}

                                                </p>

                                                @if ($item->quantity > $item->available_stock || !$item->product->is_active || $shop->status !== 'active')

                                                    <p class="text-xs text-rose-600 font-semibold mt-2">

                                                        Produk tidak tersedia atau jumlah melebihi stok.

                                                    </p>

                                                @endif

                                            </div>

                                        </div>

                                        <!-- Quantity dan Hapus -->
                                        <div class="flex flex-wrap items-center justify-between gap-4">

                                            <div>

                                                <p class="text-[10px] text-slate-400">
                                                    Total item
                                                </p>

                                                <p class="font-extrabold text-sm mt-1">

                                                    Rp{{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}

                                                </p>

                                            </div>

                                            <div class="flex items-center gap-3">

                                                <form method="POST"
                                                      action="{{ route('cart.update', $item) }}"
                                                      x-data="{ quantity: {{ (int) $item->quantity }}, max: {{ (int) $item->available_stock }} }"
                                                      class="flex items-center border border-slate-200 rounded-xl overflow-hidden">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="button"
                                                            aria-label="Kurangi jumlah"
                                                            @click="if (quantity > 1 && quantity - 1 <= max) { quantity--; $nextTick(() => $el.form.requestSubmit()); }"
                                                            :disabled="quantity <= 1 || quantity - 1 > max"
                                                            class="w-9 h-10 bg-navy-50 text-navy-900 font-bold disabled:opacity-40">

                                                        −

                                                    </button>

                                                    <input type="number"
                                                           name="quantity"
                                                           x-model.number="quantity"
                                                           min="1"
                                                           :max="max"
                                                           @change="if (quantity >= 1 && quantity <= max) $el.form.requestSubmit()"
                                                           class="w-14 h-10 text-center text-xs font-bold border-0">

                                                    <button type="button"
                                                            aria-label="Tambah jumlah"
                                                            @click="if (quantity < max) { quantity++; $nextTick(() => $el.form.requestSubmit()); }"
                                                            :disabled="quantity >= max"
                                                            class="w-9 h-10 bg-navy-50 text-navy-900 font-bold disabled:opacity-40">

                                                        +

                                                    </button>

                                                </form>

                                                <form method="POST"
                                                      action="{{ route('cart.destroy', $item) }}">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            title="Hapus makanan"
                                                            aria-label="Hapus {{ $item->product->name }}"
                                                            class="w-10 h-10 flex items-center justify-center border border-slate-200 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">

                                                        <svg class="w-5 h-5"
                                                             fill="none" stroke="currentColor"
                                                             viewBox="0 0 24 24">

                                                            <path stroke-width="1.7"
                                                                  stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  d="M3 6h18 M9 6V3h6v3 M5 6l1 15h12l1-15 M10 10v7 M14 10v7"/>

                                                        </svg>

                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                            <div class="px-6 py-4 border-t border-slate-100 flex justify-between items-center">

                                <span class="text-xs text-slate-500">
                                    Subtotal toko
                                </span>

                                <span class="text-sm font-extrabold">

                                    Rp{{ number_format($shopSubtotal, 0, ',', '.') }}

                                </span>

                            </div>

                        </section>

                    @endforeach

                @endif

            </div>

            <!-- Ringkasan Belanja -->
            <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-4">

                <div class="foodora-card p-6 space-y-6">

                    <div>

                        <h2 class="text-lg font-extrabold">
                            Ringkasan Pesanan
                        </h2>

                        <p class="text-xs text-slate-400 mt-1">
                            Rincian belanja makananmu.
                        </p>

                    </div>

                    <div class="space-y-4 text-sm">

                        <div class="flex items-center justify-between">

                            <span class="text-slate-500">Jumlah makanan</span>

                            <span class="font-bold">{{ $quantityTotal }} item</span>

                        </div>

                        <div class="flex items-center justify-between">

                            <span class="text-slate-500">Jumlah toko</span>

                            <span class="font-bold">{{ $groupedCarts->count() }} toko</span>

                        </div>

                        <div class="flex items-center justify-between">

                            <span class="text-slate-500">Subtotal</span>

                            <span class="font-bold">

                                Rp{{ number_format($totalPrice, 0, ',', '.') }}

                            </span>

                        </div>

                    </div>

                    <div class="border-t border-dashed border-slate-200 pt-5">

                        <div class="text-xs text-slate-500">
                            Total Produk
                        </div>

                        <div class="text-3xl font-extrabold tracking-tight mt-2">

                            Rp{{ number_format($totalPrice, 0, ',', '.') }}

                        </div>

                        <p class="text-[11px] text-slate-400 mt-2">

                            Biaya pengiriman dihitung saat checkout.

                        </p>

                    </div>

                    @if ($cartItems->isEmpty() || $hasStockProblem)

                        <button disabled
                                class="w-full py-4 rounded-xl bg-slate-100 text-slate-400 font-bold text-sm cursor-not-allowed">

                            Lanjut ke Checkout

                        </button>

                        @if ($hasStockProblem)

                            <p class="text-xs text-rose-600">

                                Perbarui atau hapus produk yang tidak tersedia terlebih dahulu.

                            </p>

                        @endif

                    @else

                        <a href="{{ route('cart.checkout') }}"
                           class="block w-full foodora-button py-4 text-center text-sm">

                            Lanjut ke Checkout →

                        </a>

                    @endif

                </div>

                <div class="bg-navy-50 border border-navy-100 rounded-2xl p-5 flex items-start gap-3">

                    <svg class="w-6 h-6 text-navy-700 shrink-0"
                         fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-width="1.6"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 2l9 4v6c0 5-9 10-9 10S3 17 3 12V6l9-4z M8 12l3 3 5-6"/>

                    </svg>

                    <div>

                        <div class="text-xs font-extrabold">

                            Belanja dengan nyaman

                        </div>

                        <p class="text-xs text-slate-500 leading-relaxed mt-1">

                            Pilih metode pembayaran dan alamat pengiriman
                            pada halaman checkout.

                        </p>

                    </div>

                </div>

            </aside>

        </div>

    </div>

</x-app-layout>