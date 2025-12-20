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
        if (!Schema::hasTable('partners')) {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
                $table->string('name', 255); // اسم الشريك (عربي)
                $table->string('name_en', 255)->nullable(); // اسم الشريك (إنجليزي)
                $table->text('description')->nullable(); // الوصف (عربي)
                $table->text('description_en')->nullable(); // الوصف (إنجليزي)
                $table->string('partner_type', 100)->nullable(); // نوع الشريك (ممول، منفذ، شريك استراتيجي، شريك تقني، إلخ)
                $table->string('partner_type_en', 100)->nullable(); // نوع الشريك (إنجليزي)
                $table->string('logo')->nullable(); // شعار الشريك
                $table->string('website')->nullable(); // الموقع الإلكتروني
                $table->string('email')->nullable(); // البريد الإلكتروني
                $table->string('phone')->nullable(); // رقم الهاتف
                $table->text('address')->nullable(); // العنوان
                $table->text('address_en')->nullable(); // العنوان (إنجليزي)
                $table->date('partnership_start_date')->nullable(); // تاريخ بداية الشراكة
                $table->text('partnership_details')->nullable(); // تفاصيل الشراكة
                $table->text('partnership_details_en')->nullable(); // تفاصيل الشراكة (إنجليزي)
                $table->string('contact_person')->nullable(); // الشخص المسؤول عن التواصل
                $table->string('contact_person_en')->nullable(); // الشخص المسؤول (إنجليزي)
                $table->string('slug')->unique()->nullable(); // رابط SEO
                $table->string('slug_en')->unique()->nullable(); // رابط SEO (إنجليزي)
                $table->boolean('is_featured')->default(false); // مميز
                $table->boolean('is_active')->default(true); // نشط
                $table->integer('display_order')->default(0); // ترتيب العرض
                $table->integer('views_count')->default(0); // عدد المشاهدات
                $table->text('meta_keywords')->nullable(); // كلمات مفتاحية SEO
                $table->text('meta_description')->nullable(); // وصف SEO
            $table->timestamps();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
