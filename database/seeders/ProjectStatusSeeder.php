<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProjectStatus;

class ProjectStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'قيد التخطيط', 'name_en' => 'Planning', 'color' => 'info'],
            ['name' => 'قيد التنفيذ', 'name_en' => 'In Progress', 'color' => 'primary'],
            ['name' => 'قيد المراجعة', 'name_en' => 'Under Review', 'color' => 'warning'],
            ['name' => 'مكتمل', 'name_en' => 'Completed', 'color' => 'success'],
            ['name' => 'متوقف', 'name_en' => 'On Hold', 'color' => 'secondary'],
            ['name' => 'ملغي', 'name_en' => 'Cancelled', 'color' => 'danger'],
            ['name' => 'قيد التمويل', 'name_en' => 'Funding', 'color' => 'info'],
        ];

        foreach ($statuses as $status) {
            ProjectStatus::firstOrCreate(
                ['name' => $status['name']],
                $status
            );
        }
    }
}
