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
        if (!Schema::hasTable('content_types')) {
        Schema::create('content_types', function (Blueprint $table) {
            $table->id();
                $table->string('type', 100)->nullable();
                $table->string('type_en', 100)->nullable();
                $table->tinyInteger('stats')->default(1); // 1 = active, 0 = inactive
            $table->timestamps();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_types');
    }
};
