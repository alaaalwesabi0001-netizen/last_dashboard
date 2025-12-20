<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RequestType;
use App\Models\RequestCategory;

class RequestTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['category' => 'سجل مشروعك', 'request_name' => 'سجل مشروعك', 'request_name_en' => null],
            ['category' => 'روج مشروعك', 'request_name' => 'سجل الآن لروج مشروعك', 'request_name_en' => null],
            ['category' => 'خدمات', 'request_name' => 'خدمات التدريب', 'request_name_en' => null],
            ['category' => 'خدمات', 'request_name' => 'خدمات التمويل', 'request_name_en' => null],
            ['category' => 'خدمات', 'request_name' => 'خدمات الاستشارات', 'request_name_en' => null],
            ['category' => 'خدمات', 'request_name' => 'خدمات التسويق', 'request_name_en' => null],
            ['category' => 'إعلانات', 'request_name' => 'إعلان عن فرصة تعاقد', 'request_name_en' => null],
            ['category' => 'إعلانات', 'request_name' => 'إعلان عن فرصة تطوع', 'request_name_en' => null],
            ['category' => 'إعلانات', 'request_name' => 'إعلان عن فرصة تدريب', 'request_name_en' => null],
        ];

        foreach ($types as $type) {
            $category = RequestCategory::where('Request_type', $type['category'])->first();
            if ($category) {
                RequestType::firstOrCreate(
                    [
                        'category_id' => $category->id,
                        'request_name' => $type['request_name']
                    ],
                    [
                        'request_name_en' => $type['request_name_en']
                    ]
                );
            }
        }
    }
}
