<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Form extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'table_name',
        'slug',
        'description',
        'is_active',
        'settings'
    ];
    
    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean'
    ];
    
    public function fields()
    {
        return $this->hasMany(FormField::class)->orderBy('sort_order');
    }
    
    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }
    
    public function getDynamicTableNameAttribute()
    {
        return $this->table_name;
    }
}

