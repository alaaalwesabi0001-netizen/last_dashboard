<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RequestStatusType;

class RequestStatusTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['status_name' => 'قيد المراجعة', 'status_name_en' => 'Pending'],
            ['status_name' => 'قيد التنفيذ', 'status_name_en' => 'In Progress'],
            ['status_name' => 'مكتمل', 'status_name_en' => 'Completed'],
            ['status_name' => 'موافق عليه', 'status_name_en' => 'Approved'],
            ['status_name' => 'تعذر اعتماد الطلب', 'status_name_en' => 'Unable to Approve'],
            ['status_name' => 'مُعاد للمستخدم', 'status_name_en' => 'Returned'],
            ['status_name' => 'ملغي ', 'status_name_en' => 'Canceled'],
        ];

        foreach ($statuses as $status) {
            RequestStatusType::firstOrCreate(
                ['status_name' => $status['status_name']],
                $status
            );
        }
    }
}
