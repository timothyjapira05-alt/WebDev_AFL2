<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Tropical Splash',
                'description' => 'Kesegaran maksimal semangka, nanas, dan lemon untuk cuaca panas, rehidrasi alami, dan melancarkan pencernaan.',
                'ingredients' => 'Watermelon, Pineapple, Lemon',
                'price' => 20000,
                'image' => 'assets/Tropical_Splash.jpg',
            ],
            [
                'name' => 'Fresh Immunity',
                'description' => 'Nutrisi manis alami nanas, apel, dan wortel untuk kulit bercahaya dan perlindungan ekstra sistem imun tubuh.',
                'ingredients' => 'Pineapple, Apple, Carrot',
                'price' => 20000,
                'image' => 'assets/Fresh_Immunity.jpg',
            ],
            [
                'name' => 'Green Vitality',
                'description' => 'Cara segar menikmati sayur pakcoy tanpa rasa langu dengan kombinasi nanas dan apel renyah untuk detoks alami.',
                'ingredients' => 'Pineapple, Apple, Pakcoy',
                'price' => 20000,
                'image' => 'assets/Green_Vitality.jpg',
            ],
        ];

        // Hapus produk selain 3 produk asli agar database tetap bersih
        $originalNames = array_column($products, 'name');
        DB::table('products')->whereNotIn('name', $originalNames)->delete();

        foreach ($products as $product) {
            $slug = Str::slug($product['name']);
            DB::table('products')->updateOrInsert(
                ['name' => $product['name']],
                [
                    'slug' => $slug,
                    'description' => $product['description'],
                    'ingredients' => $product['ingredients'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
