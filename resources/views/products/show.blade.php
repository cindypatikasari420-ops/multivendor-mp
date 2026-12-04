
@php
    $galleryImages = collect($product->all_images)
        ->map(fn ($path) => asset('storage/' . $path))
        ->values();
@endphp

<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('status'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
                    ✓ {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-semibold">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <div
                class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 md:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8"
                x-data="{
                    selectedVariantId: {{ $product->variants->first()?->id ?? 'null' }},
                    selectedPrice: {{ $product->variants->first()?->price ?? $product->price }},
                    selectedStock: {{ $product->variants->first()?->stock ?? $product->stock }},
                    qty: 1,

                    images: @js($galleryImages),
                    activePhoto: 0,
                    touchStart: 0,

                    pickVariant(id, price, stock) {
                        this.selectedVariantId = id;
                        this.selectedPrice = price;
                        this.selectedStock = stock;

                        if (this.qty > stock) {
                            this.qty = Math.max(1, stock);
                        }
                    },

                    nextPhoto() {
                        if (this.images.length > 1) {
                            this.activePhoto =
                                (this.activePhoto + 1) % this.images.length;
                        }
                    },

                    previousPhoto() {
                        if (this.images.length > 1) {
                            this.activePhoto =
                                (this.activePhoto - 1 + this.images.length)
                                % this.images.length;
                        }
                    },

                    handleTouchStart(event) {
                        this.touchStart = event.changedTouches[0].clientX;
                    },

                    handleTouchEnd(event) {
                        const end = event.changedTouches[0].clientX;
                        const distance = end - this.touchStart;

                        if (Math.abs(distance) > 45) {
                            if (distance < 0) {
                                this.nextPhoto();
                            } else {
                                this.previousPhoto();
                            }
                        }
                    }
                }"
            >

                {{-- GALERI FOTO PRODUK --}}
                <div class="lg:col-span-5 space-y-4">

                    <div
                        class="relative aspect-square rounded-2xl bg-slate-100 overflow-hidden border border-slate-200"
                        @touchstart="handleTouchStart($event)"
                        @touchend="handleTouchEnd($event)"
                    >

                        <template x-if="images.length > 0">
                            <img
                                :src="images[activePhoto]"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover transition duration-300"
                            >
                        </template>

                        <template x-if="images.length === 0">
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm font-semibold">
                                Tidak Ada Gambar
                            </div>
                        </template>

                        {{-- TOMBOL SEBELUMNYA --}}
                        <button
                            type="button"
                            x-show="images.length > 1"
                            @click="previousPhoto()"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow flex items-center justify-center text-slate-800 hover:bg-white"
                            aria-label="Foto sebelumnya"
                        >
                            &#10094;
                        </button>

                        {{-- TOMBOL BERIKUTNYA --}}
                        <button
                            type="button"
                            x-show="images.length > 1"
                            @click="nextPhoto()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow flex items-center justify-center text-slate-800 hover:bg-white"
                            aria-label="Foto berikutnya"
                        >
                            &#10095;
                        </button>

                        {{-- INDIKATOR FOTO --}}
                        <div
                            x-show="images.length > 1"
                            class="absolute bottom-3 right-3 bg-black/65 text-white text-xs font-bold px-3 py-1.5 rounded-full"
                        >
                            <span x-text="activePhoto + 1"></span>
                            /
                            <span x-text="images.length"></span>
                        </div>

                    </div>

                    {{-- THUMBNAIL --}}
                    <div
                        x-show="images.length > 1"
                        class="flex gap-2 overflow-x-auto pb-2"
                    >
                        <template x-for="(photo, index) in images" :key="index">
                            <button
                                type="button"
                                @click="activePhoto = index"
                                class="shrink-0 w-16 h-16 md:w-20 md:h-20 rounded-xl overflow-hidden border-2 transition"
                                :class="activePhoto === index
                                    ? 'border-emerald-600 ring-2 ring-emerald-100'
                                    : 'border-slate-200 opacity-70 hover:opacity-100'"
                            >
                                <img
                                    :src="photo"
                                    alt="Thumbnail produk"
                                    class="w-full h-full object-cover"
                                >
                            </button>
                        </template>
                    </div>

                    <p class="text-xs text-slate-400 text-center"
                       x-show="images.length > 1">
                        Geser foto ke kiri atau kanan untuk melihat foto lainnya
                    </p>

                </div>

                {{-- INFORMASI PRODUK --}}
                <div class="lg:col-span-7 flex flex-col justify-between space-y-6">

                    <div class="space-y-4">

                        <div class="flex flex-wrap items-center gap-2 text-xs">

                            <span class="px-3 py-1 bg-emerald-50 text-emerald-700 font-bold rounded-full">
                                {{ $product->category?->name ?? 'Umum' }}
                            </span>

                            <span class="text-slate-400">•</span>

                            <span class="text-slate-500 font-semibold">
                                Berat: {{ $product->weight ?? 0 }}{{ $product->weight_unit ?? 'gr' }}
                            </span>

                        </div>

                        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                            {{ $product->name }}
                        </h1>

                        <div class="text-3xl font-extrabold text-emerald-600">
                            Rp
                            <span x-text="Number(selectedPrice).toLocaleString('id-ID')">
                                {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- INFORMASI TOKO --}}
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-wrap items-center justify-between gap-3">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center text-sm">
                                    {{ strtoupper(substr($product->shop->name, 0, 2)) }}
                                </div>

                                <div>

                                    <a
                                        href="{{ route('shops.show', $product->shop) }}"
                                        class="font-extrabold text-sm text-slate-900 hover:text-emerald-600"
                                    >
                                        🏪 {{ $product->shop->name }}
                                    </a>

                                    <div class="text-xs text-slate-500">
                                        📍 {{ $product->shop->city ?? 'Indonesia' }}
                                    </div>

                                </div>
                            </div>

                            <div class="flex items-center gap-2">

                                @auth
                                    @if (!Auth::user()->hasRole('admin') && Auth::id() !== $product->shop->user_id)
                                        <a
                                            href="{{ route('chats.vendor', $product->shop) }}"
                                            class="px-3.5 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl"
                                        >
                                            💬 Chat Penjual
                                        </a>
                                    @endif
                                @else
                                    <a
                                        href="{{ route('login') }}"
                                        class="px-3.5 py-2 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl"
                                    >
                                        Login untuk Chat
                                    </a>
                                @endauth

                                <a
                                    href="{{ route('shops.show', $product->shop) }}"
                                    class="px-3.5 py-2 bg-white text-slate-700 border border-slate-200 text-xs font-bold rounded-xl"
                                >
                                    Kunjungi Toko
                                </a>

                            </div>
                        </div>

                        {{-- VARIAN --}}
                        @if ($product->variants->isNotEmpty())

                            <div class="space-y-2 pt-2">

                                <label class="block text-xs font-bold text-slate-700 uppercase">
                                    Pilih Varian:
                                </label>

                                <div class="flex flex-wrap gap-2">

                                    @foreach ($product->variants as $variant)

                                        <button
                                            type="button"
                                            @click="pickVariant(
                                                {{ $variant->id }},
                                                {{ $variant->price }},
                                                {{ $variant->stock }}
                                            )"
                                            :class="selectedVariantId === {{ $variant->id }}
                                                ? 'border-emerald-600 bg-emerald-50 text-emerald-800'
                                                : 'border-slate-200 bg-white text-slate-700'"
                                            class="px-4 py-2 rounded-xl border text-xs font-bold"
                                        >
                                            {{ $variant->label }}
                                            (Stok: {{ $variant->stock }})
                                        </button>

                                    @endforeach

                                </div>

                            </div>

                        @endif

                        {{-- DESKRIPSI --}}
                        <div class="pt-2 space-y-1.5">

                            <h2 class="text-xs font-extrabold text-slate-700 uppercase">
                                Deskripsi Produk
                            </h2>

                            <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                                {{ $product->description ?: 'Tidak ada deskripsi tambahan untuk produk ini.' }}
                            </div>

                        </div>

                    </div>

                    {{-- KERANJANG --}}
                    <div class="pt-4 border-t border-slate-100">

                        @auth

                            @if (!Auth::user()->hasRole('admin') && Auth::id() !== $product->shop->user_id)

                                <form
                                    action="{{ route('cart.store', $product) }}"
                                    method="POST"
                                    class="flex flex-wrap items-center gap-4"
                                >

                                    @csrf

                                    <input
                                        type="hidden"
                                        name="product_variant_id"
                                        :value="selectedVariantId"
                                    >

                                    <div class="flex items-center border border-slate-300 rounded-xl overflow-hidden">

                                        <button
                                            type="button"
                                            @click="if (qty > 1) qty--"
                                            class="px-3.5 py-2.5 font-bold"
                                        >
                                            -
                                        </button>

                                        <input
                                            type="number"
                                            name="quantity"
                                            x-model="qty"
                                            min="1"
                                            :max="selectedStock"
                                            class="w-16 text-center border-0 focus:ring-0 text-sm font-bold"
                                        >

                                        <button
                                            type="button"
                                            @click="if (qty < selectedStock) qty++"
                                            class="px-3.5 py-2.5 font-bold"
                                        >
                                            +
                                        </button>

                                    </div>

                                    <div class="text-xs font-semibold text-slate-500">
                                        Stok tersedia:
                                        <span
                                            class="font-extrabold text-slate-900"
                                            x-text="selectedStock"
                                        >
                                            {{ $product->stock }}
                                        </span>
                                    </div>

                                    <button
                                        type="submit"
                                        :disabled="selectedStock < 1 || qty < 1 || qty > selectedStock"
                                        class="flex-1 min-w-[200px] py-3.5 px-6 bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white text-sm font-extrabold rounded-2xl"
                                    >
                                        <span x-text="selectedStock > 0 ? '🛒 + Masukkan Keranjang' : 'Stok Habis'"></span>
                                    </button>

                                </form>

                            @endif

                        @else

                            <a
                                href="{{ route('login') }}"
                                class="block w-full py-3.5 px-6 bg-emerald-600 text-white text-sm font-extrabold text-center rounded-2xl"
                            >
                                Masuk untuk Membeli Produk Ini
                            </a>

                        @endauth

                    </div>

                </div>

            </div>

            {{-- ULASAN PEMBELI --}}
            @if ($product->reviews->isNotEmpty())

                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 md:p-8 space-y-4">

                    <h2 class="text-lg font-extrabold text-slate-900">
                        ⭐ Ulasan Pembeli ({{ $product->reviews->count() }})
                    </h2>

                    <div class="divide-y divide-slate-100">

                        @foreach ($product->reviews as $review)

                            <div class="py-4 space-y-1">

                                <div class="flex items-center justify-between">

                                    <span class="font-bold text-sm text-slate-900">
                                        {{ $review->user->name ?? 'Pelanggan' }}
                                    </span>

                                    <span class="text-xs font-extrabold text-amber-500">
                                        {{ str_repeat('★', $review->rating) }}
                                    </span>

                                </div>

                                <p class="text-xs text-slate-600">
                                    {{ $review->comment }}
                                </p>

                            </div>

                        @endforeach

                    </div>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>
