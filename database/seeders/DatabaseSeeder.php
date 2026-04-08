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
    protected array $productImages = [
        'assets/img/arrivel/arrivel_1.png',
        'assets/img/arrivel/arrivel_2.png',
        'assets/img/arrivel/arrivel_3.png',
        'assets/img/arrivel/arrivel_4.png',
        'assets/img/arrivel/arrivel_5.png',
        'assets/img/arrivel/arrivel_6.png',
        'assets/img/product/product_list_1.png',
        'assets/img/product/product_list_2.png',
        'assets/img/product/product_list_3.png',
        'assets/img/product/product_list_4.png',
        'assets/img/product/product_list_5.png',
        'assets/img/product/product_list_6.png',
    ];

    /**
     * Seed the application's database.
     *
     * @return void
     */
   public function run()
{
    if (Products::count() > 0) {
        $this->fillMissingProductImages();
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

    protected function fillMissingProductImages(): void
    {
        $imageCount = count($this->productImages);

        Products::query()
            ->where(function ($query) {
                $query->whereNull('image')->orWhere('image', '');
            })
            ->get()
            ->values()
            ->each(function (Products $product, int $index) use ($imageCount) {
                $product->update([
                    'image' => $this->productImages[$index % $imageCount],
                ]);
            });
    }
}

