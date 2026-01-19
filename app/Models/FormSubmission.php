<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FormSubmission extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'form_id',
        'submission_table',
        'record_id',
        'ip_address',
        'user_agent',
        'metadata'
    ];
    
    protected $casts = [
        'metadata' => 'array'
    ];
    
    public function form()
    {
        return $this->belongsTo(Form::class);
    }
    
    public function getDynamicDataAttribute()
    {
        return \Illuminate\Support\Facades\DB::table($this->submission_table)->find($this->record_id);
    }
}

