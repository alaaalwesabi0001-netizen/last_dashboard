<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProjectCategory;

class ProjectCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'مشاريع تجارية', 'name_en' => 'Commercial Projects', 'description' => 'المشاريع التجارية والتجارة'],
            ['name' => 'مشاريع صناعية', 'name_en' => 'Industrial Projects', 'description' => 'المشاريع الصناعية والتصنيع'],
            ['name' => 'مشاريع خدمية', 'name_en' => 'Service Projects', 'description' => 'المشاريع الخدمية'],
            ['name' => 'مشاريع تقنية', 'name_en' => 'Technology Projects', 'description' => 'المشاريع التقنية والبرمجية'],
            ['name' => 'مشاريع زراعية', 'name_en' => 'Agricultural Projects', 'description' => 'المشاريع الزراعية'],
            ['name' => 'مشاريع سياحية', 'name_en' => 'Tourism Projects', 'description' => 'المشاريع السياحية والترفيهية'],
            ['name' => 'مشاريع تعليمية', 'name_en' => 'Educational Projects', 'description' => 'المشاريع التعليمية والتدريبية'],
            ['name' => 'مشاريع صحية', 'name_en' => 'Health Projects', 'description' => 'المشاريع الصحية والطبية'],
        ];

        foreach ($categories as $category) {
            ProjectCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
