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
        if (!Schema::hasTable('news')) {
            Schema::create('news', function (Blueprint $table) {
                $table->id();
                $table->string('title'); // العنوان
                $table->text('content'); // المحتوى
                $table->text('excerpt')->nullable(); // ملخص الخبر
                $table->string('image')->nullable(); // الصورة الرئيسية
                $table->foreignId('category_id')->nullable()->constrained('news_categories')->onDelete('set null'); // الفئة
                $table->foreignId('author_id')->nullable()->constrained('users')->onDelete('set null'); // الكاتب
                $table->enum('status', ['draft', 'published', 'archived'])->default('draft'); // حالة النشر
                $table->string('slug')->unique()->nullable(); // رابط الخبر
                $table->text('meta_keywords')->nullable(); // الكلمات المفتاحية
                $table->text('meta_description')->nullable(); // وصف SEO
                $table->dateTime('published_at')->nullable(); // تاريخ النشر
                $table->boolean('is_featured')->default(false); // خبر مميز
                $table->boolean('is_active')->default(true); // نشط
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
        Schema::dropIfExists('news');
    }
};
