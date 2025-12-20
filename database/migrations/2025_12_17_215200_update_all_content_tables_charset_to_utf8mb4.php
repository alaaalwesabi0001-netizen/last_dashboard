<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = ['pages', 'content_types', 'contents', 'content_info', 'content_details'];
        
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                // Update table charset and collation
                DB::statement("ALTER TABLE `{$table}` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                
                // Update text/varchar columns
                $columns = DB::select("SHOW COLUMNS FROM `{$table}` WHERE Type LIKE '%varchar%' OR Type LIKE '%text%'");
                
                foreach ($columns as $column) {
                    $columnName = $column->Field;
                    $columnType = $column->Type;
                    $isNullable = $column->Null === 'YES' ? 'NULL' : 'NOT NULL';
                    $default = $column->Default !== null ? "DEFAULT '{$column->Default}'" : '';
                    
                    DB::statement("ALTER TABLE `{$table}` MODIFY `{$columnName}` {$columnType} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci {$isNullable} {$default}");
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = ['pages', 'content_types', 'contents', 'content_info', 'content_details'];
        
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::statement("ALTER TABLE `{$table}` CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci");
            }
        }
    }
};

