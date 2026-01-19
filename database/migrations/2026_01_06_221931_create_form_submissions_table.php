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
        if (!Schema::hasTable('form_submissions')) {
            Schema::create('form_submissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('form_id')->constrained()->onDelete('cascade');
                $table->string('submission_table'); // اسم الجدول الذي تم حفظ البيانات فيه
                $table->integer('record_id'); // ID السجل في الجدول الديناميكي
                $table->ipAddress('ip_address')->nullable(); // IP المرسل
                $table->string('user_agent')->nullable(); // متصفح المستخدم
                $table->json('metadata')->nullable(); // معلومات إضافية
                $table->timestamps();
                
                $table->index(['form_id', 'created_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_submissions');
    }
};
