<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Premium T-Shirt',
                'price' => 29.99,
                'description' => 'High-quality cotton t-shirt with premium finish. Available in multiple colors and sizes.',
                'image' => 'tshirt.jpg'
            ],
            [
                'name' => 'Wireless Headphones',
                'price' => 89.99,
                'description' => 'Bluetooth wireless headphones with noise cancellation and premium sound quality.',
                'image' => 'headphones.jpg'
            ],
            [
                'name' => 'Smart Watch',
                'price' => 199.99,
                'description' => 'Feature-rich smartwatch with health monitoring, GPS, and long battery life.',
                'image' => 'smartwatch.jpg'
            ],
            [
                'name' => 'Laptop Backpack',
                'price' => 49.99,
                'description' => 'Durable laptop backpack with multiple compartments and water-resistant material.',
                'image' => 'backpack.jpg'
            ],
            [
                'name' => 'Coffee Maker',
                'price' => 79.99,
                'description' => 'Programmable coffee maker with built-in grinder and multiple brewing options.',
                'image' => 'coffeemaker.jpg'
            ],
            [
                'name' => 'Yoga Mat',
                'price' => 34.99,
                'description' => 'Non-slip yoga mat made from eco-friendly materials with carrying strap.',
                'image' => 'yogamat.jpg'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
