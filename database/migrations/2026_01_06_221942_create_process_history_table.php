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
        if (!Schema::hasTable('Process_History')) {
            Schema::create('Process_History', function (Blueprint $table) {
                $table->id();
                $table->integer('user_id')->nullable();
                $table->string('process_type', 100)->nullable();
                $table->text('process')->nullable();
                $table->tinyInteger('stats')->default(1);
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable()->default(null);
                
                $table->index('user_id');
                $table->index('process_type');
                $table->index('created_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Process_History');
    }
};
