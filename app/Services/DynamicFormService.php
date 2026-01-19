<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DynamicFormService
{
    public function createFormTable($tableName, $fields)
    {
        Schema::create($tableName, function ($table) use ($fields) {
            $table->id();
            
            foreach ($fields as $field) {
                $this->addColumn($table, $field);
            }
            
            $table->timestamps();
            $table->softDeletes();
        });
        
        return $tableName;
    }
    
    private function addColumn($table, $field)
    {
        $columnName = Str::snake($field['field_name']);
        
        switch ($field['field_type']) {
            case 'textarea':
            case 'text':
                $table->text($columnName)->nullable();
                break;
                
            case 'number':
                $table->decimal($columnName, 15, 2)->nullable();
                break;
                
            case 'email':
            case 'tel':
            case 'url':
                $table->string($columnName)->nullable();
                break;
                
            case 'date':
                $table->date($columnName)->nullable();
                break;
                
            case 'datetime':
                $table->datetime($columnName)->nullable();
                break;
                
            case 'file':
            case 'image':
                $table->string($columnName)->nullable(); // لحفظ مسار الملف
                break;
                
            case 'checkbox':
                $table->boolean($columnName)->default(false);
                break;
                
            case 'select':
            case 'radio':
                $table->string($columnName)->nullable();
                break;
                
            default:
                $table->string($columnName)->nullable();
        }
    }
    
    public function updateFormTable($oldTableName, $newFields, $existingFields)
    {
        // كود لتحديث الجدول عند تعديل الحقول
        // يمكن إضافة/تعديل/حذف الحقول
    }
    
    public function deleteFormTable($tableName)
    {
        if (Schema::hasTable($tableName)) {
            Schema::dropIfExists($tableName);
        }
    }
}

