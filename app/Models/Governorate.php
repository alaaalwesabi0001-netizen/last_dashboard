<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Governorate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'code',
        'latitude',
        'longitude',
        'display_order',
        'is_active',
        'description',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'display_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get all projects in this governorate
     */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Get active projects count
     */
    public function getActiveProjectsCountAttribute()
    {
        return $this->projects()->where('is_active', true)->count();
    }
}
