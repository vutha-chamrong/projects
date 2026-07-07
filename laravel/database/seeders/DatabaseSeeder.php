<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Demo Customer
        User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        $categories = [
            'Electronics' => [
                ['Wireless Headphones', 79.99, 40],
                ['Smartwatch', 149.99, 25],
                ['Bluetooth Speaker', 49.99, 60],
                ['4K Action Camera', 199.99, 15],
            ],
            'Clothing' => [
                ['Classic Denim Jacket', 59.99, 30],
                ['Running Shoes', 89.99, 50],
                ['Cotton T-Shirt', 19.99, 100],
                ['Wool Sweater', 64.99, 20],
            ],
            'Home & Kitchen' => [
                ['Stainless Steel Cookware Set', 129.99, 18],
                ['Espresso Machine', 249.99, 10],
                ['Air Fryer', 99.99, 22],
                ['Ceramic Dinnerware Set', 74.99, 16],
            ],
            'Books' => [
                ['The Art of Programming', 34.99, 45],
                ['Modern Web Design', 29.99, 35],
                ['A History of the Future', 24.99, 28],
            ],
        ];

        foreach ($categories as $categoryName => $products) {

        $category = Category::firstOrCreate(
              ['slug' => Str::slug($categoryName)],
               [
                 'name' => $categoryName,
                 'description' => "Explore our range of {$categoryName}.",
               ]
        );

        foreach ($products as [$name, $price, $stock]) {

        Product::firstOrCreate(
            ['slug' => Str::slug($name)],
            [
                'category_id' => $category->id,
                'name' => $name,
                'description' => "{$name} — high quality product from our {$categoryName} collection.",
                'price' => $price,
                'stock' => $stock,
                'image_url' => 'https://placehold.co/600x400?text=' . urlencode($name),
                'is_active' => true,
            ]
        );
    }
}
