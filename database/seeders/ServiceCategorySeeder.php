<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use Illuminate\Support\Str;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'خدمات التمويل', 'name_en' => 'Funding Services', 'description' => 'خدمات التمويل والقروض للمشاريع الصغيرة', 'icon' => 'bi-cash-coin', 'display_order' => 1],
            ['name' => 'خدمات التدريب', 'name_en' => 'Training Services', 'description' => 'برامج التدريب وورش العمل', 'icon' => 'bi-book', 'display_order' => 2],
            ['name' => 'خدمات الاستشارات', 'name_en' => 'Consulting Services', 'description' => 'الاستشارات الإدارية والتقنية', 'icon' => 'bi-lightbulb', 'display_order' => 3],
            ['name' => 'خدمات التسويق', 'name_en' => 'Marketing Services', 'description' => 'خدمات التسويق والترويج', 'icon' => 'bi-megaphone', 'display_order' => 4],
            ['name' => 'خدمات التكنولوجيا', 'name_en' => 'Technology Services', 'description' => 'خدمات التكنولوجيا والبرمجيات', 'icon' => 'bi-laptop', 'display_order' => 5],
            ['name' => 'خدمات الترخيص', 'name_en' => 'Licensing Services', 'description' => 'خدمات الترخيص والتسجيل', 'icon' => 'bi-file-earmark-check', 'display_order' => 6],
            ['name' => 'خدمات الشبكات', 'name_en' => 'Networking Services', 'description' => 'خدمات التواصل وبناء الشبكات', 'icon' => 'bi-people', 'display_order' => 7],
            ['name' => 'خدمات أخرى', 'name_en' => 'Other Services', 'description' => 'خدمات متنوعة أخرى', 'icon' => 'bi-grid', 'display_order' => 8],
        ];

        foreach ($categories as $category) {
            ServiceCategory::firstOrCreate(
                ['name' => $category['name']],
                [
                    'name_en' => $category['name_en'],
                    'description' => $category['description'],
                    'icon' => $category['icon'],
                    'slug' => Str::slug($category['name']),
                    'display_order' => $category['display_order'],
                ]
            );
        }
    }
}
