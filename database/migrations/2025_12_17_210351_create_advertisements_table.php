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
        if (!Schema::hasTable('advertisements')) {
            Schema::create('advertisements', function (Blueprint $table) {
                $table->id();
                $table->string('title'); // عنوان الإعلان
                $table->text('description')->nullable(); // وصف الإعلان
                $table->string('image')->nullable(); // صورة الإعلان
                $table->string('link_url')->nullable(); // رابط الإعلان
                $table->enum('position', ['header', 'sidebar', 'footer', 'content', 'popup'])->default('sidebar'); // موقع الإعلان
                $table->dateTime('start_date')->nullable(); // تاريخ البدء
                $table->dateTime('end_date')->nullable(); // تاريخ الانتهاء
                $table->enum('status', ['draft', 'active', 'expired', 'inactive'])->default('draft'); // حالة الإعلان
                $table->integer('display_order')->default(0); // ترتيب العرض
                $table->integer('clicks_count')->default(0); // عدد النقرات
                $table->integer('impressions_count')->default(0); // عدد مرات العرض
                $table->boolean('is_active')->default(true); // نشط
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
        Schema::dropIfExists('advertisements');
    }
};
