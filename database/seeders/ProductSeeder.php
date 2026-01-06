<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get Admin User
        $user = User::where('role', 'admin')->first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Admin Yoghurt',
                'email' => 'admin@yoghurt.com',
                'role' => 'admin',
                'password' => bcrypt('password'),
            ]);
        }

        // Get Categories
        $catBotol = Category::where('slug', 'botol')->firstOrCreate([
            'name' => 'Botol',
            'slug' => 'botol'
        ]);
        
        $catBatang = Category::where('slug', 'batang')->firstOrCreate([
            'name' => 'Batang',
            'slug' => 'batang'
        ]);

        // Sample Products
        $products = [
            [
                'title' => 'Yoghurt Sehati 250ml',
                'category_id' => $catBotol->id,
                'description' => 'Yoghurt Sehati 250 ml dibuat dari susu sapi segar pilihan yang difermentasi secara alami untuk menghasilkan rasa lembut, segar, dan creamy.',
                'price' => 6000,
                'unit' => 'botol',
                'stock' => 50,
                'image' => '250ml.jpeg'
            ],
            [
                'title' => 'Yoghurt Sehati 500ml',
                'category_id' => $catBotol->id,
                'description' => 'Yoghurt Sehati 500 ml dibuat dari susu sapi segar pilihan yang difermentasi secara alami. Cocok untuk dinikmati bersama keluarga.',
                'price' => 15000,
                'unit' => 'botol',
                'stock' => 30,
                'image' => '500ml.jpeg'
            ],
            [
                'title' => 'Yoghurt Sehati 1000ml',
                'category_id' => $catBotol->id,
                'description' => 'Yoghurt Sehati 1 liter untuk kebutuhan stok harian Anda. Lebih hemat dan lebih puas.',
                'price' => 35000,
                'unit' => 'botol',
                'stock' => 20,
                'image' => '1liter.jpeg'
            ],
            [
                'title' => 'Es Krim Yoghurt',
                'category_id' => $catBatang->id,
                'description' => 'Es krim yoghurt sehat menyegarkan dengan berbagai varian rasa buah alami.',
                'price' => 2000,
                'unit' => 'pcs',
                'stock' => 100,
                'image' => 'batangyoghurt.png'
            ],
        ];

        foreach ($products as $p) {
            $slug = Str::slug($p['title']) . '-' . Str::random(6);
            
            $product = Product::create([
                'user_id' => $user->id,
                'category_id' => $p['category_id'],
                'title' => $p['title'],
                'slug' => $slug,
                'description' => $p['description'],
                'price' => $p['price'],
                'unit' => $p['unit'],
                'stock' => $p['stock'],
                'status' => 'available',
                'is_visible' => 1,
            ]);

            // Create Image - use 'images/' prefix as files are in public/images/
            ProductImage::create([
                'product_id' => $product->id,
                'path' => 'images/' . $p['image'],
                'sort_order' => 0
            ]);
        }
    }
}
