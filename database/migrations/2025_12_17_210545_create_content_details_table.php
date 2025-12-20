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
        if (!Schema::hasTable('content_details')) {
        Schema::create('content_details', function (Blueprint $table) {
            $table->id();
                $table->foreignId('content_info_id')->nullable()->constrained('content_info')->onDelete('cascade');
                $table->string('URL', 100)->nullable();
                $table->text('additional_info')->nullable();
                $table->text('additional_info_en')->nullable();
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
        Schema::dropIfExists('content_details');
    }
};
