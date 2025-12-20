<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentInfo extends Model
{
    use HasFactory;

    protected $table = 'content_info';

    protected $fillable = [
        'content_id',
        'content_type_id',
        'content',
        'content_en',
        'file_path',
        'file_type',
        'file_name',
        'stats',
    ];

    protected $casts = [
        'stats' => 'boolean',
    ];

    public function content()
    {
        return $this->belongsTo(Content::class, 'content_id');
    }

    public function contentType()
    {
        return $this->belongsTo(ContentType::class, 'content_type_id');
    }

    public function contentDetails()
    {
        return $this->hasMany(ContentDetail::class, 'content_info_id');
    }

    public function scopeActive($query)
    {
        return $query->where('stats', 1);
    }
}
