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
        if (!Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->string('name'); // اسم الخدمة
                $table->text('description')->nullable(); // وصف مختصر
                $table->text('full_description')->nullable(); // وصف تفصيلي
                $table->foreignId('category_id')->nullable()->constrained('service_categories')->onDelete('set null'); // فئة الخدمة
                $table->string('image')->nullable(); // صورة الخدمة
                $table->string('icon')->nullable(); // أيقونة الخدمة
                
                // معلومات الخدمة
                $table->enum('service_type', ['free', 'paid', 'subscription'])->default('free'); // نوع الخدمة
                $table->decimal('price', 10, 2)->nullable(); // السعر
                $table->string('duration')->nullable(); // مدة الخدمة (مثال: 30 يوم، 3 أشهر)
                $table->text('requirements')->nullable(); // متطلبات الخدمة
                $table->text('benefits')->nullable(); // فوائد الخدمة
                $table->string('external_link')->nullable(); // رابط خارجي للخدمة
                
                // معلومات إدارية
                $table->enum('status', ['active', 'inactive', 'coming_soon'])->default('active'); // حالة الخدمة
                $table->boolean('is_featured')->default(false); // خدمة مميزة
                $table->boolean('is_active')->default(true); // نشط
                $table->integer('display_order')->default(0); // ترتيب العرض
                $table->integer('requests_count')->default(0); // عدد الطلبات
                $table->integer('views_count')->default(0); // عدد المشاهدات
                
                // SEO
                $table->string('slug')->unique()->nullable(); // رابط الخدمة
                $table->text('meta_keywords')->nullable(); // كلمات مفتاحية
                $table->text('meta_description')->nullable(); // وصف SEO
                
                $table->text('notes')->nullable(); // ملاحظات
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
