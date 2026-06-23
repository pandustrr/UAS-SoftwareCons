<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop Asus ROG',
            'description' => 'Laptop gaming dengan performa tinggi, processor Intel Core i7, RAM 16GB, SSD 512GB.',
            'price' => 18000000,
            'stock' => 5,
        ]);

        Product::create([
            'name' => 'Keyboard Mechanical',
            'description' => 'Keyboard mechanical dengan switch RGB Blue, sangat nyaman untuk mengetik dan gaming.',
            'price' => 850000,
            'stock' => 15,
        ]);

        Product::create([
            'name' => 'Mouse Gaming',
            'description' => 'Mouse gaming ergonomis dengan sensor DPI hingga 12000, memiliki tombol makro tambahan.',
            'price' => 350000,
            'stock' => 25,
        ]);
    }
}
