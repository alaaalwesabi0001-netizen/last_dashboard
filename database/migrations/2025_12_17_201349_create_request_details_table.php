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
        Schema::create('request_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('Request_type_id')->nullable()->constrained('request_types')->onDelete('set null');
            $table->text('request_name')->nullable();
            $table->text('request_name_en')->nullable();
            $table->enum('selected', ['question', 'answer', 'alert'])->default('question');
            $table->enum('selected_en', ['question', 'answer', 'alert'])->default('question');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_details');
    }
};
