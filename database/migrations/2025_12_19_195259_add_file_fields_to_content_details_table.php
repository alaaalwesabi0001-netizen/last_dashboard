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
        Schema::table('content_details', function (Blueprint $table) {
            // يمكن استخدام URL للروابط الخارجية أو الملفات المخزنة خارجياً
            // الحقل URL موجود بالفعل، لكن سنوسعه ليدعم الملفات أيضاً
            $table->string('URL', 500)->change(); // توسيع حجم URL لدعم روابط أطول
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('content_details', function (Blueprint $table) {
            $table->string('URL', 100)->change();
        });
    }
};
