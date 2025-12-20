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
        Schema::table('users', function (Blueprint $table) {
            // Remove old role column if exists
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
            
            // Add new columns
            $table->string('token_id', 100)->nullable()->after('id');
            $table->foreignId('role_id')->nullable()->after('token_id')->constrained('roles')->onDelete('set null');
            $table->string('phone', 15)->nullable()->after('email');
            $table->tinyInteger('stats')->default(1)->after('phone'); // 1 = active, 0 = inactive
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['token_id', 'role_id', 'phone', 'stats']);
            
            // Restore old columns
            $table->enum('role', ['Admin', 'Employee'])->default('Employee')->after('email');
            $table->boolean('is_active')->default(true)->after('role');
        });
    }
};
