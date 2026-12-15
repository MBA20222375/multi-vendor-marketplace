<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * @return array<int, array{name_ar: string, name_en: string, slug: string, icon: string}>
     */
    public static function data(): array
    {
        return [
            ['name_ar' => 'إلكترونيات', 'name_en' => 'Electronics', 'slug' => 'electronics', 'icon' => 'electronics'],
            ['name_ar' => 'أزياء وملابس', 'name_en' => 'Fashion', 'slug' => 'fashion', 'icon' => 'fashion'],
            ['name_ar' => 'منزل ومطبخ', 'name_en' => 'Home & Kitchen', 'slug' => 'home-kitchen', 'icon' => 'home'],
            ['name_ar' => 'جمال وعناية', 'name_en' => 'Beauty & Care', 'slug' => 'beauty', 'icon' => 'beauty'],
            ['name_ar' => 'رياضة ولياقة', 'name_en' => 'Sports & Fitness', 'slug' => 'sports', 'icon' => 'sports'],
            ['name_ar' => 'ألعاب أطفال', 'name_en' => 'Toys & Kids', 'slug' => 'toys', 'icon' => 'toys'],
            ['name_ar' => 'كتب ومكتبات', 'name_en' => 'Books & Stationery', 'slug' => 'books', 'icon' => 'books'],
            ['name_ar' => 'بقالة', 'name_en' => 'Grocery', 'slug' => 'grocery', 'icon' => 'grocery'],
        ];
    }

    public function run(): void
    {
        foreach (self::data() as $index => $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category + ['sort_order' => $index, 'is_active' => true]
            );
        }
    }
}
