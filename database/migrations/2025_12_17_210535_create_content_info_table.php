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
        if (!Schema::hasTable('content_info')) {
        Schema::create('content_info', function (Blueprint $table) {
            $table->id();
                $table->foreignId('content_id')->nullable()->constrained('contents')->onDelete('cascade');
                $table->foreignId('content_type_id')->nullable()->constrained('content_types')->onDelete('set null');
                $table->text('content')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable();
                $table->text('content_en')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable();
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
        Schema::dropIfExists('content_info');
    }
};
