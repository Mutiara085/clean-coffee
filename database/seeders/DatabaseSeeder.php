<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::firstOrCreate(
            ['email' => 'admin@cleancoffee.test'],
            [
                'name' => 'Admin Clean Coffee',
                'password' => bcrypt('admin123'),
                'is_admin' => true,
            ]
        );

        // Kategori
        $categories = [
            'Kopi Susu' => 'kopi-susu',
            'Kopi Hitam' => 'kopi-hitam',
            'Non Kopi' => 'non-kopi',
            'Pastry' => 'pastry',
            'Snack' => 'snack',
        ];

        $categoryModels = [];
        foreach ($categories as $name => $slug) {
            $categoryModels[$slug] = Category::firstOrCreate(['slug' => $slug], ['name' => $name]);
        }

        // Produk / menu contoh
        $products = [
            ['Kopi Susu Gula Aren', 'kopi-susu', 22000, 'Espresso, susu segar, dan gula aren asli. Manis pas, creamy, favorit banyak orang.'],
            ['Cappuccino Klasik', 'kopi-susu', 25000, 'Espresso dengan foam susu lembut dan taburan bubuk kayu manis.'],
            ['Americano', 'kopi-hitam', 18000, 'Espresso shot diseduh dengan air panas, rasa kopi yang bold dan bersih.'],
            ['Kopi Tubruk', 'kopi-hitam', 15000, 'Kopi hitam tradisional, disangrai medium, disajikan sederhana dan otentik.'],
            ['Matcha Latte', 'non-kopi', 27000, 'Bubuk matcha premium dipadukan susu segar, creamy dan menyegarkan.'],
            ['Chocolate Latte', 'non-kopi', 26000, 'Cokelat premium dengan susu segar, cocok untuk yang tidak minum kopi.'],
            ['Croissant Butter', 'pastry', 20000, 'Croissant renyah berlapis dengan aroma butter yang khas.'],
            ['Banana Cake', 'pastry', 18000, 'Cake pisang lembut, cocok untuk teman ngopi santai.'],
            ['French Fries', 'snack', 17000, 'Kentang goreng renyah dengan bumbu house blend.'],
        ];

        foreach ($products as [$name, $catSlug, $price, $desc]) {
            Product::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categoryModels[$catSlug]->id,
                    'name' => $name,
                    'description' => $desc,
                    'price' => $price,
                    'stock' => rand(10, 50),
                    'is_active' => true,
                ]
            );
        }
    }
}
