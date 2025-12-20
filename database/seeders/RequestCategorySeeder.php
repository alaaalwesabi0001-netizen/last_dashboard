<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RequestCategory;

class RequestCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['Request_type' => 'سجل مشروعك', 'Request_type_en' => null],
            ['Request_type' => 'روج مشروعك', 'Request_type_en' => null],
            ['Request_type' => 'خدمات', 'Request_type_en' => null],
            ['Request_type' => 'إعلانات', 'Request_type_en' => null],
            ['Request_type' => 'تسهيلات حكومية', 'Request_type_en' => null],
            ['Request_type' => 'اتصل بنا', 'Request_type_en' => null],
        ];

        foreach ($categories as $category) {
            RequestCategory::firstOrCreate(
                ['Request_type' => $category['Request_type']],
                $category
            );
        }
    }
}
