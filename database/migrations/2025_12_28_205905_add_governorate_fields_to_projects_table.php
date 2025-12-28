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
        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('governorate_id')->nullable()->after('location')->constrained('governorates')->onDelete('set null');
            $table->decimal('latitude', 10, 8)->nullable()->after('governorate_id'); // خط العرض للموقع الجغرافي
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude'); // خط الطول للموقع الجغرافي
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['governorate_id']);
            $table->dropColumn(['governorate_id', 'latitude', 'longitude']);
        });
    }
};
