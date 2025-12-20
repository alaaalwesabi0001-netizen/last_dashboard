<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_name',
        'page_name_en',
        'stats',
    ];

    protected $casts = [
        'stats' => 'boolean',
    ];

    public function contents()
    {
        return $this->hasMany(Content::class, 'page_id');
    }

    public function scopeActive($query)
    {
        return $query->where('stats', 1);
    }
}
