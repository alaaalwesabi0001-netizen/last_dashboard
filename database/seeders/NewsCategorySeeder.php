<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NewsCategory;
use Illuminate\Support\Str;

class NewsCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'أخبار الهيئة', 'name_en' => 'Authority News', 'description' => 'أخبار ومستجدات الهيئة العامة للمشاريع الصغيرة'],
            ['name' => 'مشاريع ناجحة', 'name_en' => 'Success Stories', 'description' => 'قصص نجاح المشاريع الصغيرة'],
            ['name' => 'فرص تمويل', 'name_en' => 'Funding Opportunities', 'description' => 'فرص التمويل المتاحة للمشاريع'],
            ['name' => 'ورش عمل', 'name_en' => 'Workshops', 'description' => 'ورش العمل والدورات التدريبية'],
            ['name' => 'إعلانات', 'name_en' => 'Announcements', 'description' => 'الإعلانات الرسمية'],
            ['name' => 'أحداث', 'name_en' => 'Events', 'description' => 'الفعاليات والأحداث القادمة'],
        ];

        foreach ($categories as $category) {
            NewsCategory::firstOrCreate(
                ['name' => $category['name']],
                [
                    'name_en' => $category['name_en'],
                    'description' => $category['description'],
                    'slug' => Str::slug($category['name']),
                ]
            );
        }
    }
}
