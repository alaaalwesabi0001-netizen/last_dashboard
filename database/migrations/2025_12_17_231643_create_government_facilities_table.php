<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('government_facilities')) {
        Schema::create('government_facilities', function (Blueprint $table) {
            $table->id();
                $table->string('title', 255); // اسم التسهيل (عربي)
                $table->string('title_en', 255)->nullable(); // اسم التسهيل (إنجليزي)
                $table->text('short_description')->nullable(); // الوصف القصير
                $table->text('short_description_en')->nullable(); // الوصف القصير (إنجليزي)
                $table->longText('full_description')->nullable(); // الوصف الكامل
                $table->longText('full_description_en')->nullable(); // الوصف الكامل (إنجليزي)
                $table->string('providing_authority', 255)->nullable(); // الجهة المقدمة (مثل: الهيئة اليمنية للمواصفات والمقاييس)
                $table->string('providing_authority_en', 255)->nullable(); // الجهة المقدمة (إنجليزي)
                $table->string('facility_type', 100)->nullable(); // نوع التسهيل (إعفاء ضريبي، تسهيلات ترخيص، إعفاء رسوم، إلخ)
                $table->string('facility_type_en', 100)->nullable(); // نوع التسهيل (إنجليزي)
                $table->longText('requirements')->nullable(); // الشروط والمتطلبات
                $table->longText('requirements_en')->nullable(); // الشروط والمتطلبات (إنجليزي)
                $table->longText('benefits')->nullable(); // المزايا
                $table->longText('benefits_en')->nullable(); // المزايا (إنجليزي)
                $table->string('application_link')->nullable(); // رابط التقديم أو الموقع الرسمي
                $table->string('contact_info')->nullable(); // معلومات التواصل (هاتف، بريد إلكتروني)
                $table->string('image')->nullable(); // صورة التسهيل
                $table->string('document_file')->nullable(); // ملف PDF أو وثيقة
                $table->string('slug')->unique()->nullable(); // رابط SEO
                $table->string('slug_en')->unique()->nullable(); // رابط SEO (إنجليزي)
                $table->enum('status', ['draft', 'published', 'archived'])->default('draft'); // حالة النشر
                $table->boolean('is_featured')->default(false); // مميز
                $table->boolean('is_active')->default(true); // نشط
                $table->integer('display_order')->default(0); // ترتيب العرض
                $table->integer('views_count')->default(0); // عدد المشاهدات
                $table->text('meta_keywords')->nullable(); // كلمات مفتاحية SEO
                $table->text('meta_description')->nullable(); // وصف SEO
                $table->dateTime('published_at')->nullable(); // تاريخ النشر
            $table->timestamps();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('government_facilities');
    }
};
