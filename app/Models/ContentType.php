<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentType extends Model
{
    use HasFactory;

    protected $table = 'content_types';

    protected $fillable = [
        'type',
        'type_en',
        'stats',
    ];

    protected $casts = [
        'stats' => 'boolean',
    ];

    public function contentInfos()
    {
        return $this->hasMany(ContentInfo::class, 'content_type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('stats', 1);
    }
}
