<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'slug',
        'slug_en',
        'stats',
    ];

    protected $casts = [
        'stats' => 'boolean',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id');
    }

    public function contentInfos()
    {
        return $this->hasMany(ContentInfo::class, 'content_id');
    }

    public function scopeActive($query)
    {
        return $query->where('stats', 1);
    }
}
