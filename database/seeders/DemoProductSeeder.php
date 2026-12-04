<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class DemoProductSeeder extends Seeder
{
    public function run(): void
    {
        $shop = Shop::where('slug', 'medan-tech-store')->firstOrFail();

        $products = [
            [
                'category' => 'makanan-manis',
                'name' => 'Brownies Cokelat Premium',
                'slug' => 'demo-brownies-cokelat-premium',
                'description' => 'Brownies cokelat fudgy dengan taburan choco chips, cocok untuk teman minum kopi.',
                'price' => 35000,
                'stock' => 24,
                'weight' => 400,
            ],
            [
                'category' => 'makanan-manis',
                'name' => 'Dessert Box Cokelat Oreo',
                'slug' => 'demo-dessert-box-cokelat-oreo',
                'description' => 'Dessert box berlapis cokelat lembut, krim, dan remahan biskuit Oreo.',
                'price' => 28000,
                'stock' => 18,
                'weight' => 350,
            ],
            [
                'category' => 'makanan-asin',
                'name' => 'Kentang Goreng Crispy',
                'slug' => 'demo-kentang-goreng-crispy',
                'description' => 'Kentang goreng renyah disajikan dengan bumbu gurih dan saus pilihan.',
                'price' => 22000,
                'stock' => 30,
                'weight' => 250,
            ],
            [
                'category' => 'makanan-asin',
                'name' => 'Dimsum Ayam Homemade',
                'slug' => 'demo-dimsum-ayam-homemade',
                'description' => 'Dimsum ayam kukus lembut, dibuat segar dan dilengkapi saus cocolan.',
                'price' => 30000,
                'stock' => 20,
                'weight' => 300,
            ],
            [
                'category' => 'makanan-pedas',
                'name' => 'Seblak Pedas Komplit',
                'slug' => 'demo-seblak-pedas-komplit',
                'description' => 'Seblak kuah pedas dengan kerupuk, bakso, sosis, dan sayuran.',
                'price' => 25000,
                'stock' => 20,
                'weight' => 450,
            ],
            [
                'category' => 'makanan-pedas',
                'name' => 'Ayam Geprek Sambal Bawang',
                'slug' => 'demo-ayam-geprek-sambal-bawang',
                'description' => 'Ayam goreng renyah digeprek dengan sambal bawang segar.',
                'price' => 28000,
                'stock' => 22,
                'weight' => 500,
            ],
            [
                'category' => 'makanan-berat',
                'name' => 'Nasi Goreng Spesial',
                'slug' => 'demo-nasi-goreng-spesial',
                'description' => 'Nasi goreng berbumbu dengan telur, ayam, dan sayuran.',
                'price' => 30000,
                'stock' => 25,
                'weight' => 500,
            ],
            [
                'category' => 'makanan-berat',
                'name' => 'Chicken Teriyaki Rice Bowl',
                'slug' => 'demo-chicken-teriyaki-rice-bowl',
                'description' => 'Ayam teriyaki gurih manis dengan nasi hangat dan sayuran.',
                'price' => 32000,
                'stock' => 20,
                'weight' => 500,
            ],
            [
                'category' => 'camilan-snack',
                'name' => 'Keripik Pisang Cokelat',
                'slug' => 'demo-keripik-pisang-cokelat',
                'description' => 'Keripik pisang tipis dan renyah dengan lapisan cokelat.',
                'price' => 18000,
                'stock' => 35,
                'weight' => 200,
            ],
            [
                'category' => 'camilan-snack',
                'name' => 'Makaroni Crispy Gurih',
                'slug' => 'demo-makaroni-crispy-gurih',
                'description' => 'Makaroni goreng renyah dengan pilihan rasa gurih pedas.',
                'price' => 15000,
                'stock' => 40,
                'weight' => 150,
            ],
            [
                'category' => 'minuman',
                'name' => 'Es Kopi Susu Gula Aren',
                'slug' => 'demo-es-kopi-susu-gula-aren',
                'description' => 'Kopi susu dingin dengan espresso dan gula aren asli.',
                'price' => 22000,
                'stock' => 30,
                'weight' => 350,
                'weight_unit' => 'ml',
            ],
            [
                'category' => 'minuman',
                'name' => 'Matcha Latte Premium',
                'slug' => 'demo-matcha-latte-premium',
                'description' => 'Matcha latte dingin dengan rasa teh hijau yang lembut.',
                'price' => 25000,
                'stock' => 24,
                'weight' => 350,
                'weight_unit' => 'ml',
            ],
            [
                'category' => 'roti-pastry',
                'name' => 'Butter Croissant',
                'slug' => 'demo-butter-croissant',
                'description' => 'Croissant berlapis dengan tekstur renyah di luar dan lembut di dalam.',
                'price' => 18000,
                'stock' => 18,
                'weight' => 120,
            ],
            [
                'category' => 'roti-pastry',
                'name' => 'Donat Cokelat Premium',
                'slug' => 'demo-donat-cokelat-premium',
                'description' => 'Donat empuk dengan lapisan cokelat dan taburan renyah.',
                'price' => 12000,
                'stock' => 28,
                'weight' => 100,
            ],
            [
                'category' => 'frozen-food',
                'name' => 'Chicken Nugget Frozen',
                'slug' => 'demo-chicken-nugget-frozen',
                'description' => 'Nugget ayam beku siap goreng untuk stok praktis di rumah.',
                'price' => 42000,
                'stock' => 16,
                'weight' => 500,
            ],
            [
                'category' => 'frozen-food',
                'name' => 'Sosis Ayam Frozen',
                'slug' => 'demo-sosis-ayam-frozen',
                'description' => 'Sosis ayam beku yang praktis untuk sarapan dan camilan.',
                'price' => 35000,
                'stock' => 16,
                'weight' => 500,
            ],
            [
                'category' => 'makanan-sehat',
                'name' => 'Salad Buah Premium',
                'slug' => 'demo-salad-buah-premium',
                'description' => 'Potongan buah segar dengan saus yogurt dan taburan keju.',
                'price' => 28000,
                'stock' => 15,
                'weight' => 350,
            ],
            [
                'category' => 'makanan-sehat',
                'name' => 'Healthy Chicken Salad',
                'slug' => 'demo-healthy-chicken-salad',
                'description' => 'Salad sayuran segar dengan ayam panggang dan dressing ringan.',
                'price' => 34000,
                'stock' => 18,
                'weight' => 400,
            ],
        ];

        foreach ($products as $product) {
            $category = Category::where('slug', $product['category'])->firstOrFail();
            unset($product['category']);

            Product::firstOrCreate(
                ['slug' => $product['slug']],
                [
                    ...$product,
                    'shop_id' => $shop->id,
                    'category_id' => $category->id,
                    'is_active' => true,
                ]
            );
        }
    }
}
