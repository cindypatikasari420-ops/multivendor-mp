<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RemoveDummyProductsSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Daftar Produk Dummy Lama
        |--------------------------------------------------------------------------
        |
        | Berdasarkan hasil pemeriksaan database.
        | Produk asli seller tidak termasuk daftar ini.
        |
        */

        $dummyProducts = [
            1 => 'tws-wireless-earbuds-pro',
            2 => 'mechanical-keyboard-rgb-75',
            3 => 'brownies-cokelat-premium',
            4 => 'dessert-box-chocolate-oreo',
            5 => 'kentang-goreng-crispy',
            6 => 'dimsum-ayam-homemade',
            7 => 'seblak-pedas-komplit',
            8 => 'ayam-geprek-sambal-bawang',
            9 => 'nasi-goreng-spesial',
            10 => 'chicken-teriyaki-rice-bowl',
            11 => 'keripik-pisang-cokelat',
            12 => 'makaroni-crispy-gurih',
            13 => 'es-kopi-susu-gula-aren',
            14 => 'matcha-latte-premium',
            15 => 'butter-croissant',
            16 => 'donat-cokelat-premium',
            17 => 'chicken-nugget-frozen',
            18 => 'sosis-ayam-frozen',
            19 => 'salad-buah-premium',
            20 => 'healthy-chicken-salad',
        ];

        $deleted = 0;
        $disabled = 0;
        $skipped = 0;

        /*
        |--------------------------------------------------------------------------
        | Membersihkan Produk Dummy
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $dummyProducts,
            &$deleted,
            &$disabled,
            &$skipped
        ) {

            foreach ($dummyProducts as $id => $slug) {

                /*
                |--------------------------------------------------------------------------
                | Memastikan Produk Benar-Benar Produk Dummy
                |--------------------------------------------------------------------------
                */

                $product = Product::query()
                    ->where('id', $id)
                    ->where('shop_id', 1)
                    ->where('slug', $slug)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {

                    $skipped++;

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Melindungi Riwayat Pesanan dan Data Terkait
                |--------------------------------------------------------------------------
                */

                $hasOrders = $product
                    ->orderItems()
                    ->exists();

                $hasReviews = $product
                    ->reviews()
                    ->exists();

                $hasCarts = DB::table('carts')
                    ->where('product_id', $product->id)
                    ->exists();

                if (
                    $hasOrders
                    || $hasReviews
                    || $hasCarts
                ) {

                    $product->update([
                        'is_active' => false,
                    ]);

                    $disabled++;

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Menghapus Varian Produk Dummy
                |--------------------------------------------------------------------------
                */

                $product->variants()->delete();

                /*
                |--------------------------------------------------------------------------
                | Menghapus Produk Dummy
                |--------------------------------------------------------------------------
                */

                $product->delete();

                $deleted++;
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Informasi Hasil Pembersihan
        |--------------------------------------------------------------------------
        */

        $this->command->info(
            'Pembersihan produk dummy selesai.'
        );

        $this->command->info(
            'Produk dummy dihapus: ' . $deleted
        );

        $this->command->info(
            'Produk dummy dinonaktifkan: ' . $disabled
        );

        $this->command->info(
            'Produk dilewati: ' . $skipped
        );

        $this->command->info(
            'Produk asli seller tetap dipertahankan.'
        );
    }
}