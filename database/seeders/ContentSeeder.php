<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Content;
use Carbon\Carbon;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = [
            ['id' => 1, 'page_id' => 3, 'slug' => 'خدمات التدريب', 'slug_en' => null, 'created_at' => '2025-12-04 06:48:40', 'stats' => 1],
            ['id' => 2, 'page_id' => 3, 'slug' => 'خدمات التسويق', 'slug_en' => null, 'created_at' => '2025-12-04 06:48:40', 'stats' => 1],
            ['id' => 3, 'page_id' => 3, 'slug' => 'خدمات التمويل', 'slug_en' => null, 'created_at' => '2025-12-04 06:48:40', 'stats' => 1],
            ['id' => 4, 'page_id' => 3, 'slug' => 'خدمات الاستشارات', 'slug_en' => null, 'created_at' => '2025-12-04 06:48:40', 'stats' => 1],
            ['id' => 5, 'page_id' => 17, 'slug' => 'هل الهيئة تمول؟', 'slug_en' => null, 'created_at' => '2025-12-04 06:51:35', 'stats' => 1],
            ['id' => 6, 'page_id' => 17, 'slug' => 'كيف تخدمون المشاريع الصغيرة؟', 'slug_en' => null, 'created_at' => '2025-12-04 06:51:35', 'stats' => 1],
            ['id' => 7, 'page_id' => 17, 'slug' => 'كيف أقدم على قرض؟', 'slug_en' => null, 'created_at' => '2025-12-04 06:51:35', 'stats' => 1],
            ['id' => 8, 'page_id' => 17, 'slug' => 'ما نوع التمويل المقدم من الهيئة؟', 'slug_en' => null, 'created_at' => '2025-12-04 06:51:35', 'stats' => 1],
            ['id' => 9, 'page_id' => 17, 'slug' => 'كم سقف القرض الذي تقدمه الجمعيات التي تعمل الهيئة عبرها؟', 'slug_en' => null, 'created_at' => '2025-12-04 06:51:35', 'stats' => 1],
            ['id' => 10, 'page_id' => 17, 'slug' => 'كم الحد الأدنى للقروض؟', 'slug_en' => null, 'created_at' => '2025-12-04 06:51:35', 'stats' => 1],
            ['id' => 11, 'page_id' => 17, 'slug' => 'كيف أسجل مشروعي مع الهيئة؟', 'slug_en' => null, 'created_at' => '2025-12-04 06:51:35', 'stats' => 1],
            ['id' => 12, 'page_id' => 17, 'slug' => 'كيف أقدم على برامج الهيئة التدريبية؟', 'slug_en' => null, 'created_at' => '2025-12-04 06:51:35', 'stats' => 1],
            ['id' => 25, 'page_id' => 2, 'slug' => 'من نحن', 'slug_en' => null, 'created_at' => '2025-12-04 06:54:52', 'stats' => 1],
            ['id' => 26, 'page_id' => 2, 'slug' => 'الرؤية', 'slug_en' => null, 'created_at' => '2025-12-04 06:54:52', 'stats' => 1],
            ['id' => 27, 'page_id' => 2, 'slug' => 'الرسالة', 'slug_en' => null, 'created_at' => '2025-12-04 06:54:52', 'stats' => 1],
            ['id' => 28, 'page_id' => 2, 'slug' => 'أهدافنا', 'slug_en' => null, 'created_at' => '2025-12-04 06:54:52', 'stats' => 1],
            ['id' => 29, 'page_id' => 2, 'slug' => 'قيمنا', 'slug_en' => null, 'created_at' => '2025-12-04 06:54:52', 'stats' => 1],
            ['id' => 30, 'page_id' => null, 'slug' => null, 'slug_en' => null, 'created_at' => '2025-12-04 06:54:52', 'stats' => 1],
            ['id' => 31, 'page_id' => 10, 'slug' => 'تحليل سلسلة قيمة إنتاج الملابس المحلية في أمانة العاصمة صنعاء', 'slug_en' => null, 'created_at' => '2025-12-04 06:57:57', 'stats' => 1],
            ['id' => 32, 'page_id' => 13, 'slug' => 'اتصل بنا', 'slug_en' => null, 'created_at' => '2025-12-04 06:59:35', 'stats' => 1],
            ['id' => 33, 'page_id' => 13, 'slug' => 'نموذج التواصل', 'slug_en' => null, 'created_at' => '2025-12-04 06:59:35', 'stats' => 1],
            ['id' => 34, 'page_id' => 13, 'slug' => 'وسائل التواصل الاجتماعي', 'slug_en' => null, 'created_at' => '2025-12-04 06:59:35', 'stats' => 1],
            ['id' => 35, 'page_id' => 13, 'slug' => 'العنوان', 'slug_en' => null, 'created_at' => '2025-12-04 06:59:35', 'stats' => 1],
            ['id' => 36, 'page_id' => 13, 'slug' => 'البريد الالكتروني', 'slug_en' => null, 'created_at' => '2025-12-04 06:59:35', 'stats' => 1],
            ['id' => 37, 'page_id' => 16, 'slug' => 'شركاء ممولين', 'slug_en' => null, 'created_at' => '2025-12-04 07:00:42', 'stats' => 1],
            ['id' => 38, 'page_id' => 16, 'slug' => 'شركاء منفذين', 'slug_en' => null, 'created_at' => '2025-12-04 07:00:42', 'stats' => 1],
            ['id' => 39, 'page_id' => 4, 'slug' => 'مذكرةالمواصفات والمقاييس', 'slug_en' => null, 'created_at' => '2025-12-04 07:02:08', 'stats' => 1],
            ['id' => 40, 'page_id' => 12, 'slug' => 'إعلان عن فرصة للالتحاق ببرنامج تدريبي', 'slug_en' => null, 'created_at' => '2025-12-04 07:04:20', 'stats' => 1],
            ['id' => 41, 'page_id' => 12, 'slug' => 'إعلان عن فرصة تعاقد', 'slug_en' => null, 'created_at' => '2025-12-04 07:04:20', 'stats' => 1],
            ['id' => 42, 'page_id' => 12, 'slug' => 'إعلان عن فرصة للتطوع', 'slug_en' => null, 'created_at' => '2025-12-04 07:04:20', 'stats' => 1],
            ['id' => 43, 'page_id' => 11, 'slug' => 'مشروع تدريب 16 إمرأة على خياطة القطنيات بطرق صناعية', 'slug_en' => null, 'created_at' => '2025-12-04 07:07:52', 'stats' => 1],
            ['id' => 44, 'page_id' => 11, 'slug' => 'مشروع تعزيز التميكن الإقتصادي (توزيع 231 بقرة) محافظة الحديدة', 'slug_en' => null, 'created_at' => '2025-12-04 07:07:52', 'stats' => 1],
            ['id' => 45, 'page_id' => 11, 'slug' => 'مشروع حاضنات المشاريع', 'slug_en' => null, 'created_at' => '2025-12-04 07:07:52', 'stats' => 1],
            ['id' => 46, 'page_id' => 11, 'slug' => 'مشروع خياطة الجلديات لـ20 شاب من أبناء مديرية بني الحارث', 'slug_en' => null, 'created_at' => '2025-12-04 07:07:52', 'stats' => 1],
            ['id' => 47, 'page_id' => 11, 'slug' => 'مشروع تمكين المتدربات في صناعة الحقائب والأحزمة الجلدية', 'slug_en' => null, 'created_at' => '2025-12-04 07:07:52', 'stats' => 1],
            ['id' => 48, 'page_id' => 11, 'slug' => 'مشروع قروض الصيادين البيضاء - محافظة الحديدة', 'slug_en' => null, 'created_at' => '2025-12-04 07:07:52', 'stats' => 1],
            ['id' => 49, 'page_id' => 11, 'slug' => 'مشروع توزيع الثروة الحيوانية في محافظة إب', 'slug_en' => null, 'created_at' => '2025-12-04 07:07:52', 'stats' => 1],
            ['id' => 50, 'page_id' => 7, 'slug' => 'فيديوهات توعوية (صناعات المنزلية)', 'slug_en' => null, 'created_at' => '2025-12-04 07:09:46', 'stats' => 1],
            ['id' => 51, 'page_id' => 7, 'slug' => 'فلاشات توعوية (الصحة الحيوانية)', 'slug_en' => null, 'created_at' => '2025-12-04 07:09:46', 'stats' => 1],
            ['id' => 52, 'page_id' => 7, 'slug' => 'سلسلة تعلم في دقيقة', 'slug_en' => null, 'created_at' => '2025-12-04 07:09:46', 'stats' => 1],
            ['id' => 53, 'page_id' => 5, 'slug' => '"الهيئة" تختتم أسبوع التمويل بمشاركة أكثر من 60 جهة ممكنة', 'slug_en' => null, 'created_at' => '2025-12-04 07:13:00', 'stats' => 1],
            ['id' => 54, 'page_id' => 6, 'slug' => 'كليب ربيعك يا طه (المولد النبوي الشريف)', 'slug_en' => null, 'created_at' => '2025-12-04 07:13:00', 'stats' => 1],
            ['id' => 55, 'page_id' => 8, 'slug' => 'نكتفي لنرتقي (تجفيف الطماطم)', 'slug_en' => null, 'created_at' => '2025-12-04 07:13:00', 'stats' => 1],
            ['id' => 56, 'page_id' => 8, 'slug' => 'نكتفي لنرتقي (إنتاج مربى التفاح)', 'slug_en' => null, 'created_at' => '2025-12-04 07:13:00', 'stats' => 1],
            ['id' => 57, 'page_id' => 8, 'slug' => '(نكتفي لنرتقي (تسهيلات حكومية للمشاريع الصغيرة', 'slug_en' => null, 'created_at' => '2025-12-04 07:13:00', 'stats' => 1],
            ['id' => 58, 'page_id' => 9, 'slug' => 'قصة ملهم', 'slug_en' => null, 'created_at' => '2025-12-04 07:14:24', 'stats' => 1],
            ['id' => 59, 'page_id' => 9, 'slug' => 'قصة أثر', 'slug_en' => null, 'created_at' => '2025-12-04 07:14:24', 'stats' => 1],
            ['id' => 60, 'page_id' => 9, 'slug' => 'مبادرة برايد كميونتي', 'slug_en' => null, 'created_at' => '2025-12-04 07:14:24', 'stats' => 1],
        ];

        foreach ($contents as $content) {
            Content::updateOrCreate(
                ['id' => $content['id']],
                [
                    'page_id' => $content['page_id'],
                    'slug' => $content['slug'],
                    'slug_en' => $content['slug_en'],
                    'stats' => $content['stats'],
                    'created_at' => Carbon::parse($content['created_at']),
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }
}
