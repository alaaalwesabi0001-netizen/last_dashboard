<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'link_url',
        'position',
        'start_date',
        'end_date',
        'status',
        'display_order',
        'clicks_count',
        'impressions_count',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'display_order' => 'integer',
        'clicks_count' => 'integer',
        'impressions_count' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('status', 'active')
                     ->where(function($q) {
                         $q->whereNull('start_date')
                           ->orWhere('start_date', '<=', now());
                     })
                     ->where(function($q) {
                         $q->whereNull('end_date')
                           ->orWhere('end_date', '>=', now());
                     });
    }

    public function scopeByPosition($query, $position)
    {
        return $query->where('position', $position);
    }

    public function incrementClicks()
    {
        $this->increment('clicks_count');
    }

    public function incrementImpressions()
    {
        $this->increment('impressions_count');
    }
}
