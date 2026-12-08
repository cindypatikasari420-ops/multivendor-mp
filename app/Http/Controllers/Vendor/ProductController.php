<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Mengambil Toko Seller
    |--------------------------------------------------------------------------
    */

    private function getShop()
    {
        $shop = Auth::user()?->shop;

        abort_unless(
            $shop,
            403,
            'Akun kamu belum memiliki toko.'
        );

        return $shop;
    }

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Kepemilikan Produk
    |--------------------------------------------------------------------------
    */

    private function authorizeProduct(Product $product)
    {
        $shop = $this->getShop();

        abort_unless(
            (int) $product->shop_id === (int) $shop->id,
            403,
            'Kamu tidak memiliki akses ke produk ini.'
        );

        return $shop;
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Produk Seller
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $shop = $this->getShop();

        $products = $shop->products()
            ->with([
                'category',
                'variants',
                'additionalImages',
            ])
            ->latest()
            ->paginate(12);

        return view(
            'vendor.products.index',
            compact('products', 'shop')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Halaman Tambah Produk
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $shop = $this->getShop();

        $categories = Category::orderBy('name')->get();

        return view(
            'vendor.products.create',
            compact('categories', 'shop')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validasi Produk
    |--------------------------------------------------------------------------
    */

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'weight' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'weight_unit' => [
                'nullable',
                'string',
                'in:gram,kg,ml,liter,cm,meter,pcs',
            ],

            'description' => [
                'required',
                'string',
            ],

            // Foto utama
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Maksimal lima foto tambahan
            'additional_images' => [
                'nullable',
                'array',
                'max:5',
            ],

            'additional_images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Foto yang ingin dihapus
            'remove_images' => [
                'nullable',
                'array',
            ],

            'remove_images.*' => [
                'integer',
                'distinct',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            // Varian produk
            'variants' => [
                'nullable',
                'array',
            ],

            'variants.*.id' => [
                'nullable',
                'integer',
                'distinct',
            ],

            'variants.*.type' => [
                'nullable',
                'string',
                'max:50',
            ],

            'variants.*.label' => [
                'required',
                'string',
                'max:100',
            ],

            'variants.*.price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'variants.*.stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'variants.*.image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ], [
            'name.required' =>
                'Nama produk wajib diisi.',

            'category_id.required' =>
                'Silakan pilih kategori produk.',

            'category_id.exists' =>
                'Kategori produk tidak ditemukan.',

            'price.required' =>
                'Harga produk wajib diisi.',

            'price.numeric' =>
                'Harga produk harus berupa angka.',

            'stock.required' =>
                'Jumlah stok wajib diisi.',

            'stock.integer' =>
                'Jumlah stok harus berupa bilangan bulat.',

            'image.image' =>
                'Foto utama harus berupa gambar.',

            'image.mimes' =>
                'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',

            'image.max' =>
                'Ukuran foto utama maksimal 2 MB.',

            'additional_images.max' =>
                'Maksimal lima foto tambahan.',

            'additional_images.*.image' =>
                'Foto tambahan harus berupa gambar.',

            'additional_images.*.mimes' =>
                'Foto tambahan harus JPG, JPEG, PNG, atau WEBP.',

            'additional_images.*.max' =>
                'Setiap foto tambahan maksimal 2 MB.',

            'variants.*.label.required' =>
                'Nama pilihan varian wajib diisi.',

            'variants.*.price.required' =>
                'Harga setiap varian wajib diisi.',

            'variants.*.stock.required' =>
                'Stok setiap varian wajib diisi.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Foto
    |--------------------------------------------------------------------------
    */

    private function uploadImage(
        UploadedFile $file,
        string $directory,
        array &$uploadedFiles
    ): string {
        $path = $file->store(
            $directory,
            'public'
        );

        if (!$path) {
            throw ValidationException::withMessages([
                'image' =>
                    'Foto gagal diunggah. Silakan coba kembali.',
            ]);
        }

        $uploadedFiles[] = $path;

        return $path;
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus File Upload Jika Transaksi Gagal
    |--------------------------------------------------------------------------
    */

    private function cleanupUploadedFiles(array $files): void
    {
        foreach (array_unique($files) as $path) {
            Storage::disk('public')->delete($path);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Foto Tambahan
    |--------------------------------------------------------------------------
    | Perbaikan utama:
    | Gunakan ProductImage::create() dengan product_id eksplisit.
    |--------------------------------------------------------------------------
    */

    private function saveAdditionalImage(
        Product $product,
        UploadedFile $file,
        int $sortOrder,
        array &$uploadedFiles
    ): ProductImage {
        $path = $this->uploadImage(
            $file,
            'products',
            $uploadedFiles
        );

        return ProductImage::query()->create([
            'product_id' => $product->id,
            'image_path' => $path,
            'sort_order' => $sortOrder,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Memastikan Maksimal Enam Foto
    |--------------------------------------------------------------------------
    */

    private function validateImageLimit(
        int $currentAdditional,
        int $removedCount,
        int $newCount
    ): void {
        $remaining = $currentAdditional - $removedCount;

        if ($remaining + $newCount > 5) {
            throw ValidationException::withMessages([
                'additional_images' =>
                    'Maksimal enam foto produk, termasuk satu foto utama. Hapus foto lama terlebih dahulu.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Menghitung Harga dan Stok Varian
    |--------------------------------------------------------------------------
    */

    private function calculateProductData(
        array $data
    ): array {
        $variants = collect($data['variants'] ?? []);

        $price = $variants->isNotEmpty()
            ? $variants->min('price')
            : $data['price'];

        $stock = $variants->isNotEmpty()
            ? $variants->sum('stock')
            : $data['stock'];

        return [
            'variants' => $variants,
            'price' => $price,
            'stock' => $stock,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Menyimpan Produk Baru
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $shop = $this->getShop();

        $data = $this->validateProduct($request);

        $uploadedFiles = [];

        $additionalUploads = array_values(
            $request->file('additional_images', [])
        );

        $mainUpload = $request->file('image');

        // Jika foto utama kosong, foto tambahan pertama
        // otomatis menjadi foto utama.
        if (!$mainUpload && !empty($additionalUploads)) {
            $mainUpload = array_shift($additionalUploads);
        }

        if (!$mainUpload) {
            throw ValidationException::withMessages([
                'image' =>
                    'Silakan unggah minimal satu foto produk.',
            ]);
        }

        if (count($additionalUploads) > 5) {
            throw ValidationException::withMessages([
                'additional_images' =>
                    'Maksimal lima foto tambahan.',
            ]);
        }

        try {
            DB::transaction(function () use (
                $request,
                $shop,
                $data,
                $mainUpload,
                $additionalUploads,
                &$uploadedFiles
            ) {
                // Upload foto utama
                $imagePath = $this->uploadImage(
                    $mainUpload,
                    'products',
                    $uploadedFiles
                );

                // Hitung harga dan stok
                $calculated = $this->calculateProductData($data);

                $variants = $calculated['variants'];

                $slug = Str::slug($data['name']);

                if (empty($slug)) {
                    $slug = 'produk';
                }

                // Buat produk
                $product = $shop->products()->create([
                    'category_id' => $data['category_id'],
                    'name' => $data['name'],
                    'slug' => $slug . '-' . Str::random(8),
                    'description' => $data['description'] ?? null,
                    'price' => $calculated['price'],
                    'stock' => $calculated['stock'],
                    'weight' => $data['weight'] ?? 0,
                    'weight_unit' => $data['weight_unit'] ?? 'gram',
                    'image' => $imagePath,
                    'is_active' => true,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Simpan Foto Tambahan
                |--------------------------------------------------------------------------
                */

                foreach ($additionalUploads as $index => $file) {
                    $this->saveAdditionalImage(
                        $product,
                        $file,
                        $index + 1,
                        $uploadedFiles
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Simpan Varian
                |--------------------------------------------------------------------------
                */

                foreach ($variants as $index => $variant) {
                    $variantImage = $imagePath;

                    if ($request->hasFile("variants.$index.image")) {
                        $variantImage = $this->uploadImage(
                            $request->file("variants.$index.image"),
                            'products/variants',
                            $uploadedFiles
                        );
                    }

                    $product->variants()->create([
                        'variant_type' => $variant['type'] ?? 'Varian',
                        'label' => trim($variant['label']),
                        'price' => $variant['price'],
                        'stock' => $variant['stock'],
                        'image' => $variantImage,
                    ]);
                }
            });

        } catch (\Throwable $exception) {
            $this->cleanupUploadedFiles($uploadedFiles);

            throw $exception;
        }

        return redirect()
            ->route('vendor.products.index')
            ->with(
                'status',
                'Produk berhasil ditambahkan beserta galeri fotonya!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Halaman Edit Produk
    |--------------------------------------------------------------------------
    */

    public function edit(Product $product)
    {
        $shop = $this->authorizeProduct($product);

        $categories = Category::orderBy('name')->get();

        $product->load([
            'variants',
            'additionalImages',
        ]);

        return view(
            'vendor.products.edit',
            compact('product', 'categories', 'shop')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Memperbarui Produk
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Product $product
    ) {
        $this->authorizeProduct($product);

        $data = $this->validateProduct($request);

        $uploadedFiles = [];
        $filesToDelete = [];

        try {
            DB::transaction(function () use (
                $request,
                $product,
                $data,
                &$uploadedFiles,
                &$filesToDelete
            ) {
                $product = Product::query()
                    ->whereKey($product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $product->load([
                    'additionalImages',
                    'variants',
                ]);

                $oldImage = $product->image;
                $imagePath = $oldImage;

                /*
                |--------------------------------------------------------------------------
                | Foto Tambahan yang Akan Dihapus
                |--------------------------------------------------------------------------
                */

                $removeIds = collect(
                    $data['remove_images'] ?? []
                )->unique()->values();

                $imagesToRemove = $product->additionalImages()
                    ->whereIn('id', $removeIds)
                    ->get();

                if ($imagesToRemove->count() !== $removeIds->count()) {
                    throw ValidationException::withMessages([
                        'remove_images' =>
                            'Foto yang ingin dihapus tidak valid.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Upload Baru dan Batas Foto
                |--------------------------------------------------------------------------
                */

                $newUploads = array_values(
                    $request->file('additional_images', [])
                );

                $this->validateImageLimit(
                    $product->additionalImages()->count(),
                    $imagesToRemove->count(),
                    count($newUploads)
                );

                /*
                |--------------------------------------------------------------------------
                | Hapus Foto Tambahan Terpilih dari Database
                |--------------------------------------------------------------------------
                */

                foreach ($imagesToRemove as $photo) {
                    $filesToDelete[] = $photo->image_path;

                    $photo->delete();
                }

                /*
                |--------------------------------------------------------------------------
                | Ganti Foto Utama
                |--------------------------------------------------------------------------
                */

                if ($request->hasFile('image')) {
                    $imagePath = $this->uploadImage(
                        $request->file('image'),
                        'products',
                        $uploadedFiles
                    );

                    if ($oldImage) {
                        $filesToDelete[] = $oldImage;
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Jika Belum Memiliki Foto Utama
                |--------------------------------------------------------------------------
                */

                if (!$imagePath && !empty($newUploads)) {
                    $firstUpload = array_shift($newUploads);

                    $imagePath = $this->uploadImage(
                        $firstUpload,
                        'products',
                        $uploadedFiles
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Hitung Harga dan Stok
                |--------------------------------------------------------------------------
                */

                $calculated = $this->calculateProductData($data);

                $variants = $calculated['variants'];

                /*
                |--------------------------------------------------------------------------
                | Update Produk
                |--------------------------------------------------------------------------
                */

                $product->update([
                    'category_id' => $data['category_id'],
                    'name' => $data['name'],
                    'description' => $data['description'] ?? null,
                    'price' => $calculated['price'],
                    'stock' => $calculated['stock'],
                    'weight' => $data['weight'] ?? 0,
                    'weight_unit' => $data['weight_unit'] ?? 'gram',
                    'image' => $imagePath,
                    'is_active' => $request->has('is_active')
                        ? $request->boolean('is_active')
                        : $product->is_active,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Simpan Foto Tambahan Baru
                |--------------------------------------------------------------------------
                */

                $lastOrder = (int) $product->additionalImages()
                    ->max('sort_order');

                foreach ($newUploads as $index => $file) {
                    $this->saveAdditionalImage(
                        $product,
                        $file,
                        $lastOrder + $index + 1,
                        $uploadedFiles
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Update Varian Produk
                |--------------------------------------------------------------------------
                */

                $keptIds = [];

                foreach ($variants as $index => $variant) {
                    $existing = null;

                    if (!empty($variant['id'])) {
                        $existing = $product->variants()
                            ->find($variant['id']);

                        if (!$existing) {
                            throw ValidationException::withMessages([
                                'variants' =>
                                    'Varian produk tidak ditemukan.',
                            ]);
                        }
                    }

                    $variantImage = $existing?->image ?? $imagePath;

                    if (
                        $variantImage === $oldImage
                        && $imagePath !== $oldImage
                    ) {
                        $variantImage = $imagePath;
                    }

                    if ($request->hasFile("variants.$index.image")) {
                        $variantImage = $this->uploadImage(
                            $request->file("variants.$index.image"),
                            'products/variants',
                            $uploadedFiles
                        );
                    }

                    $variantData = [
                        'variant_type' => $variant['type'] ?? 'Varian',
                        'label' => trim($variant['label']),
                        'price' => $variant['price'],
                        'stock' => $variant['stock'],
                        'image' => $variantImage,
                    ];

                    if ($existing) {
                        $existing->update($variantData);

                        $keptIds[] = $existing->id;
                    } else {
                        $created = $product->variants()
                            ->create($variantData);

                        $keptIds[] = $created->id;
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Hapus Varian yang Tidak Digunakan
                |--------------------------------------------------------------------------
                */

                if (empty($keptIds)) {
                    $product->variants()->delete();
                } else {
                    $product->variants()
                        ->whereNotIn('id', $keptIds)
                        ->delete();
                }
            });

        } catch (\Throwable $exception) {
            $this->cleanupUploadedFiles($uploadedFiles);

            throw $exception;
        }

        /*
        |--------------------------------------------------------------------------
        | Hapus File Lama Setelah Transaksi Berhasil
        |--------------------------------------------------------------------------
        */

        $this->cleanupUploadedFiles($filesToDelete);

        return redirect()
            ->route('vendor.products.index')
            ->with(
                'status',
                'Produk dan galeri foto berhasil diperbarui!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Menghapus Produk
    |--------------------------------------------------------------------------
    */

    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);

        // Jangan hapus produk yang mempunyai riwayat pesanan.
        if ($product->orderItems()->exists()) {
            $product->update([
                'is_active' => false,
            ]);

            return redirect()
                ->route('vendor.products.index')
                ->with(
                    'status',
                    'Produk memiliki riwayat pesanan sehingga dinonaktifkan, bukan dihapus.'
                );
        }

        $product->load([
            'additionalImages',
            'variants',
        ]);

        $filesToDelete = [];

        if ($product->image) {
            $filesToDelete[] = $product->image;
        }

        foreach ($product->additionalImages as $photo) {
            $filesToDelete[] = $photo->image_path;
        }

        foreach ($product->variants as $variant) {
            if (
                $variant->image
                && $variant->image !== $product->image
            ) {
                $filesToDelete[] = $variant->image;
            }
        }

        DB::transaction(function () use ($product) {
            $product->variants()->delete();

            // Hapus foto tambahan dari database.
            $product->additionalImages()->delete();

            $product->delete();
        });

        $this->cleanupUploadedFiles($filesToDelete);

        return redirect()
            ->route('vendor.products.index')
            ->with(
                'status',
                'Produk dan seluruh foto berhasil dihapus!'
            );
    }
}
