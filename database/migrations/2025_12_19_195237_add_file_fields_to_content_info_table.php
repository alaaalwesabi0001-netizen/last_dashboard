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
        Schema::table('content_info', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('content_en'); // مسار الملف (صورة، فيديو، صوت، PDF)
            $table->string('file_type')->nullable()->after('file_path'); // نوع الملف: image, video, audio, pdf
            $table->string('file_name')->nullable()->after('file_type'); // اسم الملف الأصلي
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('content_info', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'file_type', 'file_name']);
        });
    }
};
