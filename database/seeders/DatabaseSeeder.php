<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Products;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        if (Products::count() > 0) {
            return;
        }

        User::factory()->count(5)->create();

        $menCat = Category::create(['name' => 'ملابس رجالية', 'parent_id' => null]);
        $womenCat = Category::create(['name' => 'ملابس نسائية', 'parent_id' => null]);
        $kidsCat = Category::create(['name' => 'ملابس أطفال', 'parent_id' => null]);

        $products = [
            ['name' => 'قميص رجالي كلاسيكي', 'description' => 'قميص رجالي أنيق مصنوع من القطن الطبيعي', 'price' => 45.99, 'category_id' => $menCat->id, 'image' => 'storage/products/men_shirt1.jpg', 'stock_quantity' => 25],
            ['name' => 'قميص رجالي رسمي', 'description' => 'قميص رسمي مناسب للمناسبات والعمل', 'price' => 59.99, 'category_id' => $menCat->id, 'image' => 'storage/products/men_shirt2.jpg', 'stock_quantity' => 30],
            ['name' => 'فستان نسائي أنيق', 'description' => 'فستان نسائي عصري بتصميم جذاب', 'price' => 79.99, 'category_id' => $womenCat->id, 'image' => 'storage/products/women_dress1.jpg', 'stock_quantity' => 20],
            ['name' => 'فستان نسائي كاجوال', 'description' => 'فستان مريح للاستخدام اليومي', 'price' => 55.99, 'category_id' => $womenCat->id, 'image' => 'storage/products/women_dress2.jpg', 'stock_quantity' => 15],
            ['name' => 'قميص أطفال ملون', 'description' => 'قميص أطفال مريح بألوان زاهية', 'price' => 29.99, 'category_id' => $kidsCat->id, 'image' => 'storage/products/kids_shirt1.jpg', 'stock_quantity' => 40],
            ['name' => 'قميص أطفال رياضي', 'description' => 'قميص رياضي للأطفال مناسب للنشاطات', 'price' => 34.99, 'category_id' => $kidsCat->id, 'image' => 'storage/products/kids_shirt2.jpg', 'stock_quantity' => 35],
        ];

        foreach ($products as $product) {
            Products::create($product);
        }

        Admin::factory()->count(2)->create();

        $this->call(SecurityBlocksSeeder::class);
    }
}
