
@php

    $savedVariants = $product
        ? $product->variants->map(fn ($variant) => [
            'id' => $variant->id,
            'type' => $variant->variant_type,
            'label' => $variant->label,
            'price' => $variant->price,
            'stock' => $variant->stock,
            'preview' => $variant->image
                ? asset('storage/' . $variant->image)
                : null,
        ])->values()->all()
        : [];

    $initialVariants = array_values(old('variants', $savedVariants) ?? []);

    $savedImages = $product
        ? $product->additionalImages->map(fn ($photo) => [
            'id' => $photo->id,
            'url' => asset('storage/' . $photo->image_path),
        ])->values()->all()
        : [];

    $initialRemovedImages = array_map(
        'intval',
        old('remove_images', [])
    );

    $initialMainPreview = $product?->image
        ? asset('storage/' . $product->image)
        : null;

@endphp

<style>
    [x-cloak] {
        display: none !important;
    }

    .foodora-product-form {
        --navy: #0b192e;
        --navy-hover: #203858;
        --border: #dce3ed;
        color: var(--navy);
    }

    .foodora-product-form .fp-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 26px;
        box-shadow: 0 3px 15px rgba(11,25,46,.035);
    }

    .foodora-product-form .fp-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 9px;
    }

    .foodora-product-form .fp-input {
        display: block;
        width: 100%;
        min-height: 48px;
        border: 1px solid var(--border);
        background: #f8fafc;
        color: var(--navy);
        border-radius: 12px;
        padding: 12px 15px;
        font-size: 14px;
        outline: none;
        transition: all .2s ease;
        box-sizing: border-box;
    }

    .foodora-product-form .fp-input:focus {
        border-color: #203858;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(11,25,46,.08);
    }

    .foodora-product-form .fp-input::placeholder {
        color: #94a3b8;
    }

    .foodora-product-form textarea.fp-input {
        min-height: 130px;
        resize: vertical;
    }

    .foodora-product-form .fp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 20px;
        border-radius: 12px;
        border: 1px solid var(--border);
        background: #ffffff;
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s ease;
    }

    .foodora-product-form .fp-btn:hover {
        background: #edf2f7;
    }

    .foodora-product-form .fp-primary {
        background: var(--navy);
        border-color: var(--navy);
        color: #ffffff;
    }

    .foodora-product-form .fp-primary:hover {
        background: var(--navy-hover);
        color: #ffffff;
    }

    .foodora-product-form .fp-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .foodora-product-form .fp-section-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--navy);
    }

    .foodora-product-form .fp-section-icon {
        width: 44px;
        height: 44px;
        background: var(--navy);
        color: #ffffff;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .foodora-product-form .fp-section-icon svg {
        width: 22px;
        height: 22px;
    }

    .foodora-product-form .fp-file {
        display: block;
        width: 100%;
        font-size: 12px;
        color: #64748b;
    }

    .foodora-product-form .fp-file::file-selector-button {
        border: 1px solid #dce3ed;
        background: #ffffff;
        color: #0b192e;
        border-radius: 9px;
        padding: 10px 14px;
        font-weight: 700;
        margin-right: 10px;
        cursor: pointer;
    }

    .foodora-product-form input[type="checkbox"] {
        accent-color: #0b192e;
    }

    .foodora-product-form .fp-hero {
        background: linear-gradient(120deg, #0b192e, #203858);
    }

    .foodora-product-form .fp-photo {
        width: 100%;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        border-radius: 12px;
    }

    .foodora-product-form .fp-photo-card {
        position: relative;
        min-width: 0;
        border: 1px solid #dce3ed;
        border-radius: 14px;
        padding: 7px;
        background: #ffffff;
        overflow: hidden;
    }

    .foodora-product-form .fp-photo-remove {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dc2626;
        color: white;
        font-size: 18px;
        cursor: pointer;
    }

    .foodora-product-form .fp-photo-selected {
        opacity: .5;
        border: 2px solid #dc2626;
    }

    @media (max-width: 640px) {
        .foodora-product-form .fp-card {
            padding: 18px;
            border-radius: 18px;
        }
    }
</style>


<div
    class="foodora-product-form py-8 md:py-10"
    x-data="foodoraProductForm(@js([
        'productName' => old('name', $product?->name ?? ''),
        'basePrice' => old('price', $product?->price ?? ''),
        'baseStock' => old('stock', $product?->stock ?? ''),
        'mainPreview' => $initialMainPreview,
        'variants' => $initialVariants,
        'savedImages' => $savedImages,
        'removedImages' => $initialRemovedImages,
        'isEdit' => $isEdit,
    ]))"
>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- KEMBALI --}}

        <a
            href="{{ route('vendor.products.index') }}"
            class="inline-flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-slate-900"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7-7l-7 7 7 7"/>
            </svg>
            Kembali ke Produk Toko
        </a>


        {{-- HEADER --}}

        <div class="fp-hero rounded-3xl p-6 md:p-8 text-white shadow-lg">

            <div class="flex items-center gap-5">

                <div class="w-16 h-16 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7l8-4 8 4v10l-8 4-8-4zM4 7l8 4 8-4M12 11v10"/>
                    </svg>
                </div>

                <div>
                    <p class="text-xs tracking-widest font-bold text-slate-300 uppercase">
                        Foodora Seller Center
                    </p>

                    <h1 class="text-2xl md:text-3xl font-extrabold mt-2">
                        {{ $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' }}
                    </h1>

                    <p class="text-sm text-slate-300 mt-2">
                        {{ $isEdit
                            ? 'Perbarui informasi menu kuliner tokomu.'
                            : 'Tambahkan menu terbaik dan mulai berjualan.' }}
                    </p>
                </div>

            </div>
        </div>


        {{-- VALIDASI --}}

        @if ($errors->any())
            <div class="bg-white border border-red-200 rounded-2xl p-5">

                <h3 class="font-extrabold text-sm text-red-700">
                    Periksa kembali informasi produk.
                </h3>

                <ul class="list-disc pl-5 mt-2 text-sm text-red-600 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif


        {{-- FORM --}}

        <form
            action="{{ $isEdit
                ? route('vendor.products.update', $product)
                : route('vendor.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
            @submit="submitting = true"
        >

            @csrf

            @if ($isEdit)
                @method('PUT')
            @endif


            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">


                {{-- BAGIAN KIRI --}}

                <div class="lg:col-span-2 space-y-6">


                    {{-- INFORMASI PRODUK --}}

                    <section class="fp-card space-y-5">

                        <div class="flex items-center gap-3 pb-5 border-b border-slate-100">

                            <div class="fp-section-icon">
                                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect x="5" y="4" width="14" height="17" rx="2"/>
                                    <path d="M9 9h6M9 13h6M9 17h4"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="fp-section-title">Informasi Produk</h2>
                                <p class="text-xs text-slate-500 mt-1">Lengkapi detail menu kulinermu.</p>
                            </div>

                        </div>


                        <div>
                            <label for="name" class="fp-label">Nama Produk *</label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                x-model="productName"
                                maxlength="255"
                                required
                                placeholder="Contoh: Nasi Ayam Geprek"
                                class="fp-input"
                            >
                        </div>


                        <div>
                            <label for="category_id" class="fp-label">Kategori Produk *</label>

                            <select id="category_id" name="category_id" required class="fp-input">

                                <option value="">Pilih kategori makanan atau minuman</option>

                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(old('category_id', $product?->category_id) == $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                            @if ($categories->isEmpty())
                                <p class="text-xs text-slate-500 mt-2">
                                    Belum ada kategori. Hubungi admin untuk menambahkan kategori.
                                </p>
                            @endif
                        </div>


                        <div>
                            <label for="description" class="fp-label">Deskripsi Produk *</label>

                            <textarea
                                id="description"
                                name="description" required
                                rows="5"
                                placeholder="Ceritakan rasa, bahan, porsi, dan keunggulan menu kulinermu..."
                                class="fp-input"
                            >{{ old('description', $product?->description) }}</textarea>
                        </div>

                    </section>


                    {{-- HARGA DAN STOK --}}

                    <section class="fp-card space-y-5">

                        <div class="flex items-center gap-3 pb-5 border-b border-slate-100">

                            <div class="fp-section-icon">
                                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect x="3" y="5" width="18" height="14" rx="3"/>
                                    <path d="M3 10h18M7 15h4"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="fp-section-title">Harga & Stok</h2>
                                <p class="text-xs text-slate-500 mt-1">Atur harga jual dan ketersediaan produk.</p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                            <div>
                                <label for="price" class="fp-label">Harga Satuan (Rp) *</label>

                                <input
                                    id="price"
                                    type="number"
                                    name="price"
                                    x-model="basePrice"
                                    min="0"
                                    step="0.01"
                                    required
                                    placeholder="15000"
                                    class="fp-input"
                                >
                            </div>


                            <div>
                                <label for="stock" class="fp-label">Stok Tersedia *</label>

                                <input
                                    id="stock"
                                    type="number"
                                    name="stock"
                                    x-model="baseStock"
                                    min="0"
                                    step="1"
                                    required
                                    placeholder="50"
                                    class="fp-input"
                                >
                            </div>


                            <div>
                                <label for="weight" class="fp-label">Berat / Volume / Ukuran</label>

                                <input
                                    id="weight"
                                    type="number"
                                    name="weight"
                                    value="{{ old('weight', $product?->weight) }}"
                                    min="0"
                                    step="any"
                                    placeholder="250"
                                    class="fp-input"
                                >
                            </div>


                            <div>
                                <label for="weight_unit" class="fp-label">Satuan Produk</label>

                                <select id="weight_unit" name="weight_unit" class="fp-input">

                                    @foreach (['gram', 'kg', 'ml', 'liter', 'cm', 'meter', 'pcs'] as $unit)
                                        <option
                                            value="{{ $unit }}"
                                            @selected(old('weight_unit', $product?->weight_unit ?? 'gram') === $unit)
                                        >
                                            {{ $unit }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                        </div>


                        <div
                            x-show="enableVariants"
                            x-cloak
                            class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-600 leading-relaxed"
                        >
                            Jika varian diaktifkan, harga produk akan mengikuti harga varian terendah dan stok produk dihitung dari total stok seluruh varian.
                        </div>

                    </section>


                    {{-- VARIAN PRODUK --}}

                    <section class="fp-card space-y-5">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <div class="flex items-center gap-3">

                                <div class="fp-section-icon">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l9 5-9 5-9-5zM3 12l9 5 9-5M3 16l9 5 9-5"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="fp-section-title">Varian Produk</h2>
                                    <p class="text-xs text-slate-500 mt-1">Pilihan rasa, ukuran, atau porsi.</p>
                                </div>

                            </div>


                            <button
                                type="button"
                                @click="toggleVariants()"
                                class="fp-btn"
                                :class="enableVariants ? 'fp-primary' : ''"
                            >
                                <span x-text="enableVariants ? 'Varian Aktif' : '+ Aktifkan Varian'"></span>
                            </button>

                        </div>


                        <div x-show="enableVariants" x-cloak x-transition class="space-y-4 pt-5 border-t border-slate-100">

                            <template x-for="(item, index) in variants" :key="item.key">

                                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 md:p-5 space-y-4">

                                    <div class="flex items-center justify-between gap-3">

                                        <h3 class="font-extrabold text-sm">
                                            Varian <span x-text="index + 1"></span>
                                        </h3>

                                        <button type="button" @click="removeVariant(index)" class="fp-btn">
                                            Hapus
                                        </button>

                                    </div>


                                    <input
                                        type="hidden"
                                        :name="`variants[${index}][id]`"
                                        :value="item.id || ''"
                                        :disabled="!enableVariants"
                                    >


                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                        <div>
                                            <label class="fp-label">Tipe Varian</label>

                                            <select
                                                :name="`variants[${index}][type]`"
                                                x-model="item.type"
                                                :disabled="!enableVariants"
                                                class="fp-input"
                                            >
                                                <option value="Ukuran">Ukuran</option>
                                                <option value="Warna">Warna</option>
                                                <option value="Rasa">Rasa</option>
                                                <option value="Porsi">Porsi</option>
                                                <option value="Topping">Topping</option>
                                                <option value="Berat / Volume">Berat / Volume</option>
                                                <option value="Rasa / Model">Rasa / Model</option>
                                                <option value="Varian">Lainnya</option>
                                            </select>
                                        </div>


                                        <div>
                                            <label class="fp-label">Nama Pilihan *</label>

                                            <input
                                                type="text"
                                                :name="`variants[${index}][label]`"
                                                x-model="item.label"
                                                :required="enableVariants"
                                                :disabled="!enableVariants"
                                                maxlength="100"
                                                placeholder="Contoh: Pedas / Jumbo"
                                                class="fp-input"
                                            >
                                        </div>

                                    </div>


                                    <div class="flex flex-wrap gap-2">

                                        <template x-for="size in ['S', 'M', 'L', 'XL', 'XXL']" :key="size">

                                            <button
                                                type="button"
                                                @click="item.type = 'Ukuran'; item.label = size"
                                                class="fp-btn"
                                                :class="item.label === size ? 'fp-primary' : ''"
                                                x-text="size"
                                            ></button>

                                        </template>

                                    </div>


                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                        <div>
                                            <label class="fp-label">Harga Varian (Rp) *</label>

                                            <input
                                                type="number"
                                                :name="`variants[${index}][price]`"
                                                x-model="item.price"
                                                :required="enableVariants"
                                                :disabled="!enableVariants"
                                                min="0"
                                                step="0.01"
                                                placeholder="15000"
                                                class="fp-input"
                                            >
                                        </div>


                                        <div>
                                            <label class="fp-label">Stok Varian *</label>

                                            <input
                                                type="number"
                                                :name="`variants[${index}][stock]`"
                                                x-model="item.stock"
                                                :required="enableVariants"
                                                :disabled="!enableVariants"
                                                min="0"
                                                step="1"
                                                placeholder="10"
                                                class="fp-input"
                                            >
                                        </div>

                                    </div>


                                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">

                                        <div class="flex-1 min-w-0">

                                            <label class="fp-label">Foto Varian (Opsional)</label>

                                            <input
                                                type="file"
                                                :name="`variants[${index}][image]`"
                                                :disabled="!enableVariants"
                                                accept="image/jpeg,image/png,image/webp"
                                                @change="previewVariantImage($event, item)"
                                                class="fp-file"
                                            >

                                            <p class="text-xs text-slate-500 mt-2">
                                                Kosongkan jika menggunakan foto utama.
                                            </p>

                                        </div>


                                        <template x-if="item.preview || mainPreview">
                                            <img
                                                :src="item.preview || mainPreview"
                                                alt="Preview varian"
                                                class="w-20 h-20 rounded-xl object-cover border border-slate-200 shrink-0"
                                            >
                                        </template>

                                    </div>

                                </div>

                            </template>


                            <button
                                type="button"
                                @click="addVariant()"
                                class="fp-btn w-full"
                                style="border-style: dashed;"
                            >
                                + Tambah Varian Lainnya
                            </button>

                        </div>

                    </section>

                </div>


                {{-- BAGIAN KANAN --}}

                <div class="space-y-6">


                    {{-- GALERI FOTO --}}

                    <section class="fp-card space-y-5">

                        <div class="flex items-center gap-3">

                            <div class="fp-section-icon">
                                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <circle cx="8" cy="8" r="2"/>
                                    <path d="M3 17l5-5 4 4 4-6 5 7"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="fp-section-title">Galeri Foto Produk</h2>
                                <p class="text-xs text-slate-500 mt-1">Maksimal 6 foto produk.</p>
                            </div>

                        </div>


                        {{-- JUMLAH FOTO --}}

                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">

                            <div class="flex justify-between items-center text-sm font-bold">

                                <span>Foto Produk</span>

                                <span
                                    x-text="`${totalImages}/6 foto`"
                                    :class="totalImages >= 6 ? 'text-red-600' : 'text-slate-700'"
                                ></span>

                            </div>

                            <div class="w-full h-2 bg-slate-200 rounded-full mt-3 overflow-hidden">

                                <div
                                    class="h-full bg-slate-800 rounded-full transition-all"
                                    :style="`width: ${(totalImages / 6) * 100}%`"
                                ></div>

                            </div>

                        </div>


                        {{-- FOTO UTAMA --}}

                        <div>

                            <label class="fp-label">Foto Utama Produk *</label>

                            <div class="relative rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 overflow-hidden">

                                <template x-if="mainPreview">
                                    <img
                                        :src="mainPreview"
                                        alt="Foto utama produk"
                                        class="w-full h-56 object-cover"
                                    >
                                </template>

                                <div x-show="!mainPreview" class="py-10 px-4 text-center">

                                    <svg class="w-12 h-12 mx-auto text-slate-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m-5 5l5-5 5 5M4 15v5h16v-5"/>
                                    </svg>

                                    <p class="font-bold text-sm mt-4">Unggah Foto Produk</p>
                                    <p class="text-xs text-slate-500 mt-2">JPG, JPEG, PNG, WEBP</p>
                                    <p class="text-xs text-slate-500 mt-1">Maksimal 2 MB per foto</p>

                                </div>

                            </div>


                            {{-- INPUT FOTO UTAMA --}}

                            <input
                                type="file"
                                name="image"
                                x-ref="mainImage"
                                accept="image/jpeg,image/png,image/webp"
                                @change="previewMainImage($event)"
                                class="hidden"
                                @if (!$isEdit) required @endif
                            >

                            {{-- INPUT FOTO TAMBAHAN --}}

                            <input
                                type="file"
                                name="additional_images[]"
                                x-ref="additionalImages"
                                multiple
                                accept="image/jpeg,image/png,image/webp"
                                class="hidden"
                            >

                            {{-- INPUT GALERI SEKALIGUS --}}

                            <input
                                type="file"
                                x-ref="galleryPicker"
                                multiple
                                accept="image/jpeg,image/png,image/webp"
                                @change="selectGalleryImages($event)"
                                class="hidden"
                            >


                            <button
                                type="button"
                                @click="$refs.galleryPicker.click()"
                                class="fp-btn fp-primary w-full mt-3"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                                </svg>

                                Pilih hingga 6 Foto Sekaligus
                            </button>

                            <p class="text-xs text-slate-500 mt-2">
                                Foto pertama otomatis menjadi foto utama. Lima foto berikutnya menjadi foto tambahan.
                            </p>

                        </div>


                        <div class="border-t border-slate-100 pt-5 space-y-4">


                            {{-- FOTO LAMA --}}

                            <template x-if="savedImages.length > 0">

                                <div class="space-y-3">

                                    <p class="text-xs font-bold text-slate-700">
                                        Foto yang sudah tersimpan
                                    </p>

                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">

                                        <template x-for="photo in savedImages" :key="photo.id">

                                            <div
                                                class="fp-photo-card"
                                                :class="removedImages.includes(Number(photo.id)) ? 'fp-photo-selected' : ''"
                                            >

                                                <img
                                                    :src="photo.url"
                                                    class="fp-photo"
                                                    alt="Foto tambahan tersimpan"
                                                >

                                                <button
                                                    type="button"
                                                    class="fp-photo-remove"
                                                    @click="toggleRemoveImage(photo.id)"
                                                    :title="removedImages.includes(Number(photo.id)) ? 'Batalkan penghapusan' : 'Hapus foto'"
                                                >
                                                    <span x-text="removedImages.includes(Number(photo.id)) ? 'â†¶' : 'Ã—'"></span>
                                                </button>

                                                <p
                                                    class="text-xs text-center mt-2 font-bold"
                                                    x-text="removedImages.includes(Number(photo.id)) ? 'Akan dihapus' : 'Tersimpan'"
                                                ></p>

                                            </div>

                                        </template>

                                    </div>

                                </div>

                            </template>


                            {{-- FOTO BARU --}}

                            <div
                                x-show="newImagePreviews.length > 0"
                                x-cloak
                                class="space-y-3"
                            >

                                <p class="text-xs font-bold text-slate-700">
                                    Preview foto baru
                                </p>

                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">

                                    <template x-for="(photo, index) in newImagePreviews" :key="photo.url">

                                        <div class="fp-photo-card">

                                            <img
                                                :src="photo.url"
                                                class="fp-photo"
                                                alt="Preview foto baru"
                                            >

                                            <button
                                                type="button"
                                                class="fp-photo-remove"
                                                @click="removeNewImage(index)"
                                                title="Hapus foto"
                                            >
                                                Ã—
                                            </button>

                                            <p class="text-xs text-center mt-2 font-bold">
                                                Foto baru
                                            </p>

                                        </div>

                                    </template>

                                </div>

                            </div>


                            {{-- FOTO DIHAPUS --}}

                            <template x-for="id in removedImages" :key="id">

                                <input
                                    type="hidden"
                                    name="remove_images[]"
                                    :value="id"
                                >

                            </template>


                            @error('image')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            @error('additional_images')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            @error('additional_images.*')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                    </section>


                    {{-- PREVIEW ETALASE --}}

                    <section class="fp-card space-y-4">

                        <h2 class="fp-section-title">Preview Etalase</h2>

                        <p class="text-xs text-slate-500">
                            Gambaran produk di halaman pelanggan.
                        </p>

                        <div class="border border-slate-200 rounded-2xl overflow-hidden">

                            <template x-if="mainPreview">
                                <img
                                    :src="mainPreview"
                                    alt="Foto etalase"
                                    class="w-full h-40 object-cover"
                                >
                            </template>

                            <div
                                x-show="!mainPreview"
                                class="h-40 bg-slate-100 flex items-center justify-center text-slate-400 text-xs"
                            >
                                Belum ada foto
                            </div>

                            <div class="p-4">

                                <h3
                                    class="font-extrabold text-sm break-words"
                                    x-text="productName || 'Nama Produk'"
                                ></h3>

                                <p
                                    class="text-lg font-extrabold mt-2"
                                    x-text="formatRupiah(displayPrice())"
                                ></p>

                                <p class="text-xs text-slate-500 mt-2">
                                    Stok: <span x-text="displayStock()"></span> pcs
                                </p>

                                <p class="text-xs text-slate-500 mt-2">
                                    <span x-text="totalImages"></span> foto produk
                                </p>

                            </div>

                        </div>

                    </section>


                    {{-- STATUS PRODUK --}}

                    @if ($isEdit)

                        <section class="fp-card">

                            <h2 class="fp-section-title mb-4">Status Produk</h2>

                            <input type="hidden" name="is_active" value="0">

                            <label class="flex items-start gap-3 cursor-pointer">

                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    @checked(old('is_active', $product->is_active))
                                    class="w-5 h-5 rounded border-slate-300"
                                >

                                <div>
                                    <p class="text-sm font-bold">Tayangkan Produk</p>

                                    <p class="text-xs text-slate-500 mt-1">
                                        Produk ditampilkan kepada pelanggan Foodora Market.
                                    </p>
                                </div>

                            </label>

                        </section>

                    @endif


                    {{-- SIMPAN --}}

                    <section class="fp-card space-y-3">

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="fp-btn fp-primary w-full"
                        >

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3h12l4 4v14H3V3zM7 3v6h10V3M7 21v-8h10v8"/>
                            </svg>

                            <span x-text="submitting ? 'Menyimpan...' : '{{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Tayangkan Produk' }}'"></span>

                        </button>

                        <a href="{{ route('vendor.products.index') }}" class="fp-btn w-full">
                            Batal
                        </a>

                        <p class="text-xs text-slate-500 text-center leading-relaxed">
                            Pastikan seluruh informasi produk sudah benar sebelum menyimpan.
                        </p>

                    </section>

                </div>

            </div>

        </form>

    </div>

</div>


{{-- JAVASCRIPT --}}

<script>

function foodoraProductForm(config) {

    return {

        productName: config.productName || '',

        basePrice: config.basePrice ?? '',

        baseStock: config.baseStock ?? '',

        mainPreview: config.mainPreview || null,

        submitting: false,

        savedImages: config.savedImages || [],

        removedImages: (config.removedImages || []).map(Number),

        newImagePreviews: [],

        newImageFiles: [],

        enableVariants: config.variants.length > 0,

        nextKey: config.variants.length + 1,

        variants: config.variants.map((item, index) => ({

            key: index + 1,

            id: item.id || null,

            type: item.type || 'Varian',

            label: item.label || '',

            price: item.price ?? '',

            stock: item.stock ?? '',

            preview: item.preview || null

        })),


        /*
        |--------------------------------------------------------------------------
        | Menghitung Seluruh Foto
        |--------------------------------------------------------------------------
        */

        get totalImages() {

            const mainCount = this.mainPreview ? 1 : 0;

            const savedCount = this.savedImages.filter(
                photo => !this.removedImages.includes(Number(photo.id))
            ).length;

            return mainCount + savedCount + this.newImagePreviews.length;

        },


        /*
        |--------------------------------------------------------------------------
        | Validasi Foto
        |--------------------------------------------------------------------------
        */

        validateImage(file) {

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                alert('Gunakan foto JPG, JPEG, PNG, atau WEBP.');

                return false;

            }

            if (file.size > 2 * 1024 * 1024) {

                alert('Ukuran setiap foto maksimal 2 MB.');

                return false;

            }

            return true;

        },


        /*
        |--------------------------------------------------------------------------
        | Pilih 6 Foto Sekaligus
        |--------------------------------------------------------------------------
        */

        selectGalleryImages(event) {

            const files = Array.from(event.target.files || []);

            if (!files.length) return;

            if (files.length > 6) {

                alert('Maksimal pilih 6 foto sekaligus.');

                event.target.value = '';

                return;

            }

            for (const file of files) {

                if (!this.validateImage(file)) {

                    event.target.value = '';

                    return;

                }

            }

            /*
             * Foto pertama untuk foto utama.
             * Foto kedua sampai keenam untuk foto tambahan.
             */

            const remainingSavedImages = this.savedImages.filter(
                photo => !this.removedImages.includes(Number(photo.id))
            ).length;

            const newAdditionalCount = files.length - 1;

            if (remainingSavedImages + newAdditionalCount > 5) {

                alert(
                    'Foto tambahan lama masih tersimpan. Hapus foto lama yang tidak diperlukan terlebih dahulu agar total foto tidak melebihi enam.'
                );

                event.target.value = '';

                return;

            }

            /*
             * Isi input foto utama.
             */

            const mainTransfer = new DataTransfer();

            mainTransfer.items.add(files[0]);

            this.$refs.mainImage.files = mainTransfer.files;


            /*
             * Isi input foto tambahan.
             */

            const additionalTransfer = new DataTransfer();

            files.slice(1).forEach(file => {

                additionalTransfer.items.add(file);

            });

            this.$refs.additionalImages.files = additionalTransfer.files;


            /*
             * Bersihkan preview sebelumnya.
             */

            if (this.mainPreview?.startsWith('blob:')) {

                URL.revokeObjectURL(this.mainPreview);

            }

            this.clearNewImagePreviews();


            /*
             * Preview foto utama.
             */

            this.mainPreview = URL.createObjectURL(files[0]);


            /*
             * Preview foto tambahan.
             */

            this.newImageFiles = files.slice(1);

            this.newImagePreviews = files.slice(1).map(file => ({

                name: file.name,

                url: URL.createObjectURL(file)

            }));

            event.target.value = '';

        },


        /*
        |--------------------------------------------------------------------------
        | Preview Foto Utama
        |--------------------------------------------------------------------------
        */

        previewMainImage(event) {

            const file = event.target.files[0];

            if (!file) return;

            if (!this.validateImage(file)) {

                event.target.value = '';

                return;

            }

            if (this.mainPreview?.startsWith('blob:')) {

                URL.revokeObjectURL(this.mainPreview);

            }

            this.mainPreview = URL.createObjectURL(file);

        },


        /*
        |--------------------------------------------------------------------------
        | Bersihkan Preview Foto Tambahan
        |--------------------------------------------------------------------------
        */

        clearNewImagePreviews() {

            this.newImagePreviews.forEach(photo => {

                if (photo.url.startsWith('blob:')) {

                    URL.revokeObjectURL(photo.url);

                }

            });

            this.newImagePreviews = [];

            this.newImageFiles = [];

        },


        /*
        |--------------------------------------------------------------------------
        | Hapus Foto Baru
        |--------------------------------------------------------------------------
        */

        removeNewImage(index) {

            this.newImageFiles.splice(index, 1);

            const removed = this.newImagePreviews.splice(index, 1);

            removed.forEach(photo => {

                if (photo.url.startsWith('blob:')) {

                    URL.revokeObjectURL(photo.url);

                }

            });

            const transfer = new DataTransfer();

            this.newImageFiles.forEach(file => {

                transfer.items.add(file);

            });

            this.$refs.additionalImages.files = transfer.files;

        },


        /*
        |--------------------------------------------------------------------------
        | Hapus / Kembalikan Foto Lama
        |--------------------------------------------------------------------------
        */

        toggleRemoveImage(id) {

            id = Number(id);

            if (this.removedImages.includes(id)) {

                this.removedImages = this.removedImages.filter(
                    item => item !== id
                );

            } else {

                this.removedImages.push(id);

            }

            if (this.totalImages > 6) {

                alert('Jumlah foto maksimal enam.');

                this.removedImages = this.removedImages.filter(
                    item => item !== id
                );

            }

        },


        /*
        |--------------------------------------------------------------------------
        | Varian Produk
        |--------------------------------------------------------------------------
        */

        toggleVariants() {

            this.enableVariants = !this.enableVariants;

            if (
                this.enableVariants &&
                this.variants.length === 0
            ) {

                this.addVariant();

            }

        },


        addVariant() {

            this.enableVariants = true;

            this.variants.push({

                key: this.nextKey++,

                id: null,

                type: 'Rasa',

                label: '',

                price: this.basePrice ?? '',

                stock: this.baseStock ?? '',

                preview: null

            });

        },


        removeVariant(index) {

            const item = this.variants[index];

            if (
                item.preview &&
                item.preview.startsWith('blob:')
            ) {

                URL.revokeObjectURL(item.preview);

            }

            this.variants.splice(index, 1);

            if (this.variants.length === 0) {

                this.enableVariants = false;

            }

        },


        /*
        |--------------------------------------------------------------------------
        | Preview Foto Varian
        |--------------------------------------------------------------------------
        */

        previewVariantImage(event, item) {

            const file = event.target.files[0];

            if (!file) return;

            if (!this.validateImage(file)) {

                event.target.value = '';

                return;

            }

            if (
                item.preview &&
                item.preview.startsWith('blob:')
            ) {

                URL.revokeObjectURL(item.preview);

            }

            item.preview = URL.createObjectURL(file);

        },


        /*
        |--------------------------------------------------------------------------
        | Harga Produk
        |--------------------------------------------------------------------------
        */

        displayPrice() {

            if (
                this.enableVariants &&
                this.variants.length > 0
            ) {

                const prices = this.variants

                    .filter(item => item.price !== '')

                    .map(item => Number(item.price));

                if (prices.length > 0) {

                    return Math.min(...prices);

                }

            }

            return Number(this.basePrice) || 0;

        },


        /*
        |--------------------------------------------------------------------------
        | Stok Produk
        |--------------------------------------------------------------------------
        */

        displayStock() {

            if (
                this.enableVariants &&
                this.variants.length > 0
            ) {

                return this.variants.reduce(

                    (total, item) =>

                        total + (Number(item.stock) || 0),

                    0

                );

            }

            return Number(this.baseStock) || 0;

        },


        /*
        |--------------------------------------------------------------------------
        | Rupiah
        |--------------------------------------------------------------------------
        */

        formatRupiah(value) {

            return new Intl.NumberFormat('id-ID', {

                style: 'currency',

                currency: 'IDR',

                maximumFractionDigits: 0

            }).format(value || 0);

        }

    };

}

</script>
