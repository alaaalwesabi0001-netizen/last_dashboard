<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'owner_id',
        'category_id',
        'status_id',
        'request_id',
        'required_capital',
        'available_capital',
        'funding_needed',
        'sector',
        'location',
        'governorate_id',
        'latitude',
        'longitude',
        'start_date',
        'expected_end_date',
        'actual_end_date',
        'attachments',
        'images',
        'notes',
        'is_featured',
        'is_active',
        'views_count',
    ];

    protected $casts = [
        'required_capital' => 'decimal:2',
        'available_capital' => 'decimal:2',
        'funding_needed' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'start_date' => 'date',
        'expected_end_date' => 'date',
        'actual_end_date' => 'date',
        'attachments' => 'array',
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'views_count' => 'integer',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function category()
    {
        return $this->belongsTo(ProjectCategory::class, 'category_id');
    }

    public function status()
    {
        return $this->belongsTo(ProjectStatus::class, 'status_id');
    }

    public function request()
    {
        return $this->belongsTo(Request::class, 'request_id');
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class, 'governorate_id');
    }

    /**
     * Calculate funding percentage
     */
    public function getFundingPercentageAttribute()
    {
        if (!$this->required_capital || $this->required_capital == 0) {
            return 0;
        }
        return round(($this->available_capital / $this->required_capital) * 100, 2);
    }

    /**
     * Get remaining funding needed
     */
    public function getRemainingFundingAttribute()
    {
        if (!$this->required_capital) {
            return 0;
        }
        return max(0, $this->required_capital - ($this->available_capital ?? 0));
    }

    /**
     * Calculate funding needed automatically
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($project) {
            if ($project->required_capital && $project->available_capital !== null) {
                $project->funding_needed = max(0, $project->required_capital - $project->available_capital);
            }
        });
    }
}
