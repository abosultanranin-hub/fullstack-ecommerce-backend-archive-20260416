<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Store;
use App\Models\Admin;

use App\Models\Category;
use App\Models\Products;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
   public function run()
{
    // تجنب تكرار البيانات إذا كانت موجودة
    if (Products::count() > 0) {
        return;
    }

    // 1. إنشاء 5 مستخدمين عشوائيين
    $users = User::factory()->count(5)->create();

    // 2. إنشاء فئات عشوائية (بدون ربط بمتجر)
    $categories = Category::factory()
        ->count(3)
        ->create([
            'parent_id' => function() {
                return Category::inRandomOrder()->first()?->id;
            }
        ]);

    // 3. لكل فئة، أنشئ 5 منتجات عشوائية
    $categories->each(function ($category) {
        Products::factory()->count(5)->create([
            'category_id' => $category->id,
        ]);
    });

    $users = Admin::factory()->count(5)->create();

    // إضافة البيانات المحظورة (دول ودومينات إيميل)
    $this->call(SecurityBlocksSeeder::class);
}
}


