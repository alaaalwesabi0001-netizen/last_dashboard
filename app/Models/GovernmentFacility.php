<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GovernmentFacility extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'short_description',
        'short_description_en',
        'full_description',
        'full_description_en',
        'providing_authority',
        'providing_authority_en',
        'facility_type',
        'facility_type_en',
        'requirements',
        'requirements_en',
        'benefits',
        'benefits_en',
        'application_link',
        'contact_info',
        'image',
        'document_file',
        'slug',
        'slug_en',
        'status',
        'is_featured',
        'is_active',
        'display_order',
        'views_count',
        'meta_keywords',
        'meta_description',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'display_order' => 'integer',
        'views_count' => 'integer',
        'published_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facility) {
            if (empty($facility->slug)) {
                $facility->slug = Str::slug($facility->title);
                // Ensure uniqueness
                $count = GovernmentFacility::where('slug', $facility->slug)->count();
                if ($count > 0) {
                    $facility->slug .= '-' . ($count + 1);
                }
            }
        });

        static::updating(function ($facility) {
            if ($facility->isDirty('title') && empty($facility->slug)) {
                $facility->slug = Str::slug($facility->title);
                // Ensure uniqueness
                $count = GovernmentFacility::where('slug', $facility->slug)->where('id', '!=', $facility->id)->count();
                if ($count > 0) {
                    $facility->slug .= '-' . ($count + 1);
                }
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where('is_active', true)
                     ->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
