@if(isset($products) && $products->count() > 0)

    <div class="grid grid-cols-2 sm:grid-cols-3
                lg:grid-cols-4 gap-4 md:gap-6">

        @foreach($products as $product)

            @php

                /*
                |--------------------------------------------------------------------------
                | Stok Produk Asli
                |--------------------------------------------------------------------------
                */

                $totalStock = $product->variants->isNotEmpty()
                    ? (int) $product->variants->sum('stock')
                    : (int) $product->stock;

                /*
                |--------------------------------------------------------------------------
                | Harga Produk Asli
                |--------------------------------------------------------------------------
                */

                if ($product->variants->isNotEmpty()) {

                    $minPrice = (float) $product->variants
                        ->min('price');

                    $maxPrice = (float) $product->variants
                        ->max('price');

                    if ($minPrice !== $maxPrice) {

                        $displayPrice =
                            'Rp ' . number_format(
                                $minPrice,
                                0,
                                ',',
                                '.'
                            )
                            . ' - Rp '
                            . number_format(
                                $maxPrice,
                                0,
                                ',',
                                '.'
                            );

                    } else {

                        $displayPrice =
                            'Rp ' . number_format(
                                $minPrice,
                                0,
                                ',',
                                '.'
                            );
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
                | Foto Produk Seller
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
                            'storage/' . ltrim(
                                $imagePath,
                                '/'
                            )
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Rating Produk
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
                */

                $productUrl = route(
                    'products.show',
                    $product->slug
                );

            @endphp

            <a href="{{ $productUrl }}"
               class="group bg-white rounded-[24px]
                      border border-slate-200
                      overflow-hidden flex flex-col
                      hover:shadow-xl hover:-translate-y-1
                      transition-all duration-300">

                <!-- FOTO PRODUK -->

                <div class="relative aspect-[4/3]
                            overflow-hidden bg-[#F0F4F9]">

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
                                    justify-center">

                            <span class="text-5xl">
                                {{ $product->category?->icon ?? '🍽️' }}
                            </span>

                            <span class="mt-3 text-xs text-slate-400">
                                Foto belum tersedia
                            </span>

                        </div>

                    @else

                        <div class="w-full h-full flex flex-col
                                    items-center justify-center
                                    bg-[#F0F4F9]">

                            <span class="text-5xl">
                                {{ $product->category?->icon ?? '🍽️' }}
                            </span>

                            <span class="mt-3 text-xs text-slate-400">
                                Foodora Menu
                            </span>

                        </div>

                    @endif

                    <!-- KATEGORI -->

                    <span class="absolute top-3 left-3
                                 bg-white/95 rounded-lg
                                 px-2.5 py-1.5
                                 text-[10px] font-bold
                                 text-[#102440] shadow-sm">

                        {{ $product->category?->name ?? 'Makanan' }}

                    </span>

                    <!-- STATUS STOK -->

                    @if($totalStock <= 0)

                        <span class="absolute bottom-3 left-3
                                     bg-[#102440] text-white
                                     text-[10px] font-bold
                                     px-3 py-1.5 rounded-lg">

                            Stok Habis

                        </span>

                    @endif

                </div>

                <!-- INFORMASI PRODUK -->

                <div class="p-4 sm:p-5 flex-1 flex flex-col">

                    <!-- NAMA TOKO -->

                    <div class="flex items-center gap-1.5
                                text-xs text-slate-500">

                        <i data-lucide="store"
                           class="w-3.5 h-3.5 shrink-0"></i>

                        <span class="truncate">

                            {{ $product->shop?->name ?? 'Toko Lokal' }}

                        </span>

                    </div>

                    <!-- NAMA PRODUK -->

                    <h3 class="mt-2.5 text-sm sm:text-base
                               font-extrabold text-[#102440]
                               line-clamp-2 leading-relaxed">

                        {{ $product->name }}

                    </h3>

                    <!-- DESKRIPSI -->

                    <p class="mt-2 text-xs text-slate-500
                              line-clamp-2 leading-relaxed">

                        {{ $product->description }}

                    </p>

                    <!-- RATING -->

                    <div class="mt-3 flex items-center gap-1.5
                                text-xs">

                        <span class="text-amber-400">
                            ★
                        </span>

                        <span class="font-bold text-[#102440]">

                            {{ $averageRating ?? 'Baru' }}

                        </span>

                        @if($reviewCount > 0)

                            <span class="text-slate-400">

                                ({{ $reviewCount }} ulasan)

                            </span>

                        @endif

                    </div>

                    <!-- HARGA -->

                    <div class="mt-auto pt-4 flex items-center
                                justify-between gap-2">

                        <div>

                            <span class="text-[10px] text-slate-400">
                                Harga
                            </span>

                            <p class="text-sm sm:text-lg
                                      font-extrabold text-[#102440]">

                                {{ $displayPrice }}

                            </p>

                        </div>

                        <span class="w-9 h-9 sm:w-10 sm:h-10
                                     shrink-0 rounded-xl
                                     bg-[#102440] text-white
                                     flex items-center
                                     justify-center
                                     group-hover:bg-[#36577F]
                                     transition">

                            <i data-lucide="arrow-up-right"
                               class="w-5 h-5"></i>

                        </span>

                    </div>

                    <!-- LOKASI DAN STOK -->

                    <div class="mt-4 pt-3 border-t border-slate-100
                                flex items-center justify-between
                                gap-2">

                        <div class="flex items-center gap-1
                                    text-[10px] text-slate-500
                                    min-w-0">

                            <i data-lucide="map-pin"
                               class="w-3.5 h-3.5 shrink-0"></i>

                            <span class="truncate">

                                {{ $product->shop?->city ?? 'Toko Lokal' }}

                            </span>

                        </div>

                        <span class="text-[10px] font-bold
                                     text-[#36577F] shrink-0">

                            @if($totalStock > 0)

                                Stok: {{ $totalStock }}

                            @else

                                Habis

                            @endif

                        </span>

                    </div>

                </div>

            </a>

        @endforeach

    </div>

@else

    <div class="bg-white rounded-3xl
                border border-slate-200
                p-10 sm:p-14 text-center">

        <div class="mx-auto w-16 h-16 rounded-full
                    bg-[#F0F4F9] flex items-center
                    justify-center text-3xl">

            🍽️

        </div>

        <h3 class="mt-4 text-lg font-extrabold text-[#102440]">

            Menu belum ditemukan

        </h3>

        <p class="mt-2 text-sm text-slate-500">

            Belum ada produk yang sesuai dengan pilihanmu.

        </p>

        <a href="{{ route('home') }}"
           class="mt-5 inline-flex items-center gap-2
                  bg-[#102440] text-white
                  px-5 py-3 rounded-xl
                  text-xs font-bold
                  hover:bg-[#36577F] transition">

            Jelajahi Semua Menu

            <i data-lucide="arrow-right"
               class="w-4 h-4"></i>

        </a>

    </div>

@endif