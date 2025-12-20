<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContentType;
use Carbon\Carbon;

class ContentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contentTypes = [
            ['id' => 1, 'type' => 'نصوص', 'type_en' => null, 'created_at' => '2025-12-03 08:35:25', 'stats' => 1],
            ['id' => 2, 'type' => 'صور ', 'type_en' => null, 'created_at' => '2025-12-03 08:35:25', 'stats' => 1],
            ['id' => 3, 'type' => 'فيديوهات', 'type_en' => null, 'created_at' => '2025-12-03 08:35:25', 'stats' => 1],
            ['id' => 4, 'type' => 'صوتيات', 'type_en' => null, 'created_at' => '2025-12-03 08:35:25', 'stats' => 1],
            ['id' => 5, 'type' => 'ملفات', 'type_en' => null, 'created_at' => '2025-12-03 08:35:25', 'stats' => 1],
            ['id' => 6, 'type' => 'روابط', 'type_en' => null, 'created_at' => '2025-12-03 08:35:25', 'stats' => 1],
        ];

        foreach ($contentTypes as $contentType) {
            ContentType::updateOrCreate(
                ['id' => $contentType['id']],
                [
                    'type' => $contentType['type'],
                    'type_en' => $contentType['type_en'],
                    'stats' => $contentType['stats'],
                    'created_at' => Carbon::parse($contentType['created_at']),
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }
}
