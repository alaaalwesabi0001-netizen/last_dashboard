<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FormField extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'form_id',
        'field_name',
        'label',
        'field_type',
        'sort_order',
        'is_required',
        'placeholder',
        'validation_rules',
        'options',
        'default_value',
        'max_length',
        'help_text',
        'is_searchable'
    ];
    
    protected $casts = [
        'is_required' => 'boolean',
        'is_searchable' => 'boolean',
        'options' => 'array',
        'validation_rules' => 'array'
    ];
    
    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}

