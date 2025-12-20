<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'description',
        'description_en',
        'partner_type',
        'partner_type_en',
        'logo',
        'website',
        'email',
        'phone',
        'address',
        'address_en',
        'partnership_start_date',
        'partnership_details',
        'partnership_details_en',
        'contact_person',
        'contact_person_en',
        'slug',
        'slug_en',
        'is_featured',
        'is_active',
        'display_order',
        'views_count',
        'meta_keywords',
        'meta_description',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'display_order' => 'integer',
        'views_count' => 'integer',
        'partnership_start_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($partner) {
            if (empty($partner->slug)) {
                $partner->slug = Str::slug($partner->name);
                // Ensure uniqueness
                $count = Partner::where('slug', $partner->slug)->count();
                if ($count > 0) {
                    $partner->slug .= '-' . ($count + 1);
                }
            }
        });

        static::updating(function ($partner) {
            if ($partner->isDirty('name') && empty($partner->slug)) {
                $partner->slug = Str::slug($partner->name);
                // Ensure uniqueness
                $count = Partner::where('slug', $partner->slug)->where('id', '!=', $partner->id)->count();
                if ($count > 0) {
                    $partner->slug .= '-' . ($count + 1);
                }
            }
        });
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
