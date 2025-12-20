<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentDetail extends Model
{
    use HasFactory;

    protected $table = 'content_details';

    protected $fillable = [
        'content_info_id',
        'URL',
        'additional_info',
        'additional_info_en',
        'stats',
    ];

    protected $casts = [
        'stats' => 'boolean',
    ];

    public function contentInfo()
    {
        return $this->belongsTo(ContentInfo::class, 'content_info_id');
    }

    public function scopeActive($query)
    {
        return $query->where('stats', 1);
    }
}
