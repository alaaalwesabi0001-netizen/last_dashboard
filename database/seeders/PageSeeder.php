<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use Carbon\Carbon;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            ['id' => 1, 'page_name' => 'الصفحة الرئيسية', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 2, 'page_name' => 'عن الهيئة', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 3, 'page_name' => 'الخدمات', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 4, 'page_name' => 'التسهيلات الحكومية', 'page_name_en' => null, 'created_at' => '2025-12-04 07:02:28', 'stats' => 1],
            ['id' => 5, 'page_name' => 'أخبار', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 6, 'page_name' => 'أناشيد', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 7, 'page_name' => 'فلاشات توعوية', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 8, 'page_name' => 'حلقات إذاعية', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 9, 'page_name' => 'قصص النجاح', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 10, 'page_name' => 'الدراسات ', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 11, 'page_name' => 'المشاريع', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 12, 'page_name' => 'الإعلانات', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 13, 'page_name' => 'إتصل بنا', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 14, 'page_name' => 'روج لمشروعك', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 15, 'page_name' => 'سجل مشروعك', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 16, 'page_name' => 'شركاؤنا', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 17, 'page_name' => 'الاسئلة الشائعة', 'page_name_en' => null, 'created_at' => '2025-12-03 08:25:54', 'stats' => 1],
            ['id' => 18, 'page_name' => 'الخريطة', 'page_name_en' => null, 'created_at' => '2025-12-04 06:26:42', 'stats' => 1],
            ['id' => 19, 'page_name' => 'الخريطة', 'page_name_en' => null, 'created_at' => '2025-12-04 06:26:53', 'stats' => 1],
            ['id' => 20, 'page_name' => 'الشات بوت', 'page_name_en' => null, 'created_at' => '2025-12-04 06:27:38', 'stats' => 1],
            ['id' => 21, 'page_name' => 'الصفحة الشخصية', 'page_name_en' => null, 'created_at' => '2025-12-04 07:15:24', 'stats' => 1],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['id' => $page['id']],
                [
                    'page_name' => $page['page_name'],
                    'page_name_en' => $page['page_name_en'],
                    'stats' => $page['stats'],
                    'created_at' => Carbon::parse($page['created_at']),
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }
}
