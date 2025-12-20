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
        if (!Schema::hasTable('contents')) {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
                $table->foreignId('page_id')->nullable()->constrained('pages')->onDelete('cascade');
                $table->string('slug', 100)->nullable();
                $table->string('slug_en', 100)->nullable();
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
        Schema::dropIfExists('contents');
    }
};
