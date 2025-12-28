<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Governorate;

class GovernorateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $governorates = [
            ['name' => 'صنعاء', 'name_en' => 'Sana\'a', 'code' => '01', 'latitude' => 15.3694, 'longitude' => 44.1910, 'display_order' => 1],
            ['name' => 'عدن', 'name_en' => 'Aden', 'code' => '02', 'latitude' => 12.7855, 'longitude' => 45.0187, 'display_order' => 2],
            ['name' => 'تعز', 'name_en' => 'Taiz', 'code' => '03', 'latitude' => 13.5779, 'longitude' => 44.0170, 'display_order' => 3],
            ['name' => 'الحديدة', 'name_en' => 'Al Hudaydah', 'code' => '04', 'latitude' => 14.7978, 'longitude' => 42.9545, 'display_order' => 4],
            ['name' => 'إب', 'name_en' => 'Ibb', 'code' => '05', 'latitude' => 13.9667, 'longitude' => 44.1667, 'display_order' => 5],
            ['name' => 'ذمار', 'name_en' => 'Dhamar', 'code' => '06', 'latitude' => 14.5427, 'longitude' => 44.4051, 'display_order' => 6],
            ['name' => 'حضرموت', 'name_en' => 'Hadramaut', 'code' => '07', 'latitude' => 15.4314, 'longitude' => 48.1833, 'display_order' => 7],
            ['name' => 'شبوة', 'name_en' => 'Shabwah', 'code' => '08', 'latitude' => 14.5500, 'longitude' => 46.8333, 'display_order' => 8],
            ['name' => 'البيضاء', 'name_en' => 'Al Bayda', 'code' => '09', 'latitude' => 13.9850, 'longitude' => 45.5747, 'display_order' => 9],
            ['name' => 'المهرة', 'name_en' => 'Al Mahrah', 'code' => '10', 'latitude' => 16.7333, 'longitude' => 52.8000, 'display_order' => 10],
            ['name' => 'الجوف', 'name_en' => 'Al Jawf', 'code' => '11', 'latitude' => 16.7833, 'longitude' => 44.7333, 'display_order' => 11],
            ['name' => 'صعدة', 'name_en' => 'Sa\'dah', 'code' => '12', 'latitude' => 16.9500, 'longitude' => 43.7667, 'display_order' => 12],
            ['name' => 'حجة', 'name_en' => 'Hajjah', 'code' => '13', 'latitude' => 15.6950, 'longitude' => 43.5975, 'display_order' => 13],
            ['name' => 'مأرب', 'name_en' => 'Marib', 'code' => '14', 'latitude' => 15.4700, 'longitude' => 45.3258, 'display_order' => 14],
            ['name' => 'أبين', 'name_en' => 'Abyan', 'code' => '15', 'latitude' => 13.6333, 'longitude' => 46.0167, 'display_order' => 15],
            ['name' => 'لحج', 'name_en' => 'Lahij', 'code' => '16', 'latitude' => 13.0567, 'longitude' => 44.8819, 'display_order' => 16],
            ['name' => 'الضالع', 'name_en' => 'Al Dhale\'e', 'code' => '17', 'latitude' => 13.7000, 'longitude' => 44.7333, 'display_order' => 17],
            ['name' => 'عمران', 'name_en' => 'Amran', 'code' => '18', 'latitude' => 15.6594, 'longitude' => 43.9439, 'display_order' => 18],
            ['name' => 'ريمة', 'name_en' => 'Raymah', 'code' => '19', 'latitude' => 14.6333, 'longitude' => 43.7000, 'display_order' => 19],
            ['name' => 'المحويت', 'name_en' => 'Al Mahwit', 'code' => '20', 'latitude' => 15.4700, 'longitude' => 43.5450, 'display_order' => 20],
            ['name' => 'سقطرى', 'name_en' => 'Socotra', 'code' => '21', 'latitude' => 12.4636, 'longitude' => 53.8231, 'display_order' => 21],
        ];

        foreach ($governorates as $governorate) {
            Governorate::create($governorate);
        }
    }
}
