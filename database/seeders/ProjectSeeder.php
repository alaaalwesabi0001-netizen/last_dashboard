<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Governorate;
use App\Models\ProjectCategory;
use App\Models\ProjectStatus;
use App\Models\User;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $governorates = Governorate::all();
        $categories = ProjectCategory::all();
        $statuses = ProjectStatus::all();
        $users = User::where('stats', 1)->get();

        if ($governorates->isEmpty() || $categories->isEmpty() || $statuses->isEmpty() || $users->isEmpty()) {
            $this->command->warn('يجب تشغيل seeders أخرى أولاً (GovernorateSeeder, ProjectCategorySeeder, ProjectStatusSeeder, AdminUserSeeder)');
            return;
        }

        $projects = [
            [
                'name' => 'مشروع تطوير البنية التحتية في صنعاء',
                'description' => 'مشروع شامل لتطوير البنية التحتية في العاصمة صنعاء',
                'sector' => 'بنية تحتية',
                'location' => 'صنعاء القديمة',
                'required_capital' => 5000000,
                'available_capital' => 2500000,
                'start_date' => '2024-01-15',
                'expected_end_date' => '2025-12-31',
            ],
            [
                'name' => 'مشروع الطاقة الشمسية في عدن',
                'description' => 'إنشاء محطة طاقة شمسية لتوليد الكهرباء',
                'sector' => 'طاقة',
                'location' => 'مدينة عدن',
                'required_capital' => 8000000,
                'available_capital' => 4000000,
                'start_date' => '2024-03-01',
                'expected_end_date' => '2026-06-30',
            ],
            [
                'name' => 'مشروع الزراعة الحديثة في تعز',
                'description' => 'تطبيق تقنيات الزراعة الحديثة لزيادة الإنتاج',
                'sector' => 'زراعة',
                'location' => 'ريف تعز',
                'required_capital' => 3000000,
                'available_capital' => 1500000,
                'start_date' => '2024-02-10',
                'expected_end_date' => '2025-08-15',
            ],
            [
                'name' => 'مشروع ميناء الحديدة',
                'description' => 'تطوير وتوسيع ميناء الحديدة',
                'sector' => 'نقل ومواصلات',
                'location' => 'مدينة الحديدة',
                'required_capital' => 12000000,
                'available_capital' => 6000000,
                'start_date' => '2024-04-20',
                'expected_end_date' => '2027-12-31',
            ],
            [
                'name' => 'مشروع التعليم في إب',
                'description' => 'بناء مدارس جديدة وتطوير التعليم',
                'sector' => 'تعليم',
                'location' => 'مدينة إب',
                'required_capital' => 4000000,
                'available_capital' => 2000000,
                'start_date' => '2024-05-01',
                'expected_end_date' => '2026-05-31',
            ],
            [
                'name' => 'مشروع الصحة في ذمار',
                'description' => 'بناء مستشفى جديد وتطوير الخدمات الصحية',
                'sector' => 'صحة',
                'location' => 'مدينة ذمار',
                'required_capital' => 6000000,
                'available_capital' => 3000000,
                'start_date' => '2024-06-15',
                'expected_end_date' => '2026-12-31',
            ],
            [
                'name' => 'مشروع السياحة في حضرموت',
                'description' => 'تطوير المناطق السياحية في حضرموت',
                'sector' => 'سياحة',
                'location' => 'مدينة المكلا',
                'required_capital' => 7000000,
                'available_capital' => 3500000,
                'start_date' => '2024-07-01',
                'expected_end_date' => '2027-06-30',
            ],
            [
                'name' => 'مشروع النفط في شبوة',
                'description' => 'استكشاف وتطوير حقول النفط',
                'sector' => 'نفط وغاز',
                'location' => 'منطقة شبوة',
                'required_capital' => 15000000,
                'available_capital' => 7500000,
                'start_date' => '2024-08-10',
                'expected_end_date' => '2028-08-31',
            ],
            [
                'name' => 'مشروع المياه في البيضاء',
                'description' => 'بناء محطات تحلية المياه',
                'sector' => 'مياه',
                'location' => 'مدينة البيضاء',
                'required_capital' => 5000000,
                'available_capital' => 2500000,
                'start_date' => '2024-09-01',
                'expected_end_date' => '2026-09-30',
            ],
            [
                'name' => 'مشروع الطرق في المهرة',
                'description' => 'بناء وتطوير شبكة الطرق',
                'sector' => 'بنية تحتية',
                'location' => 'محافظة المهرة',
                'required_capital' => 9000000,
                'available_capital' => 4500000,
                'start_date' => '2024-10-15',
                'expected_end_date' => '2027-10-31',
            ],
        ];

        foreach ($projects as $index => $projectData) {
            $governorate = $governorates->random();
            $category = $categories->random();
            $status = $statuses->random();
            $owner = $users->random();

            // إضافة إحداثيات جغرافية قريبة من المحافظة
            $projectData['governorate_id'] = $governorate->id;
            $projectData['latitude'] = $governorate->latitude + (rand(-50, 50) / 1000); // تغيير بسيط في الإحداثيات
            $projectData['longitude'] = $governorate->longitude + (rand(-50, 50) / 1000);
            $projectData['category_id'] = $category->id;
            $projectData['status_id'] = $status->id;
            $projectData['owner_id'] = $owner->id;
            $projectData['is_active'] = true;
            $projectData['is_featured'] = $index < 3; // أول 3 مشاريع مميزة
            $projectData['views_count'] = rand(0, 500);

            Project::create($projectData);
        }

        $this->command->info('تم إنشاء ' . count($projects) . ' مشروع بنجاح');
    }
}
