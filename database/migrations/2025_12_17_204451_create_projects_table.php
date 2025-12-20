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
        if (!Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المشروع
            $table->text('description')->nullable(); // وصف المشروع
            $table->foreignId('owner_id')->nullable()->constrained('users')->onDelete('set null'); // صاحب المشروع
            $table->foreignId('category_id')->nullable()->constrained('project_categories')->onDelete('set null'); // نوع المشروع
            $table->foreignId('status_id')->nullable()->constrained('project_statuses')->onDelete('set null'); // حالة المشروع
            $table->foreignId('request_id')->nullable()->constrained('requests')->onDelete('set null'); // ربط مع الطلب
            
            // معلومات مالية
            $table->decimal('required_capital', 15, 2)->nullable(); // رأس المال المطلوب
            $table->decimal('available_capital', 15, 2)->default(0); // رأس المال المتاح
            $table->decimal('funding_needed', 15, 2)->nullable(); // التمويل المطلوب
            
            // معلومات إضافية
            $table->string('sector')->nullable(); // القطاع/المجال
            $table->string('location')->nullable(); // الموقع
            $table->date('start_date')->nullable(); // تاريخ البدء
            $table->date('expected_end_date')->nullable(); // تاريخ الانتهاء المتوقع
            $table->date('actual_end_date')->nullable(); // تاريخ الانتهاء الفعلي
            
            // الملفات والصور (JSON)
            $table->json('attachments')->nullable(); // الملفات المرفقة
            $table->json('images')->nullable(); // الصور
            
            // معلومات إضافية
            $table->text('notes')->nullable(); // ملاحظات
            $table->boolean('is_active')->default(true); // نشط/غير نشط
            $table->boolean('is_featured')->default(false); // مشروع مميز
            $table->integer('views_count')->default(0); // عدد المشاهدات
            
            $table->timestamps();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
