<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Nike Air Max 270',
                'slug' => 'nike-air-max-270',
                'description' => 'Nike Air Max 270 menghadirkan gaya ikonik dengan kenyamanan maksimal.',
                'price' => 1899000,
                'stock' => 50,
                'size' => '36,37,38,39,40,41,42,43',
                'category' => 'Running',
                'image' => null
            ],
            [
                'name' => 'Adidas Ultraboost 22',
                'slug' => 'adidas-ultraboost-22',
                'description' => 'Adidas Ultraboost 22 memberikan energy return terbaik untuk lari Anda.',
                'price' => 2499000,
                'stock' => 35,
                'size' => '37,38,39,40,41,42,43,44',
                'category' => 'Running',
                'image' => null
            ],
            [
                'name' => 'Vans Old Skool',
                'slug' => 'vans-old-skool',
                'description' => 'Vans Old Skool classic dengan gaya timeless.',
                'price' => 899000,
                'stock' => 100,
                'size' => '36,37,38,39,40,41,42',
                'category' => 'Casual',
                'image' => null
            ],
            [
                'name' => 'Converse Chuck Taylor',
                'slug' => 'converse-chuck-taylor',
                'description' => 'Converse Chuck Taylor All Star classic canvas shoes.',
                'price' => 699000,
                'stock' => 80,
                'size' => '36,37,38,39,40,41,42,43',
                'category' => 'Casual',
                'image' => null
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
