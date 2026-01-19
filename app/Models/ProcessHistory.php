<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessHistory extends Model
{
    use HasFactory;

    protected $table = 'Process_History';

    protected $fillable = [
        'user_id',
        'process_type',
        'process',
        'stats'
    ];

    protected $casts = [
        'stats' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Disable automatic timestamps since the table has custom timestamp handling
     */
    public $timestamps = false;

    /**
     * Get the user that performed the process
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope to get active processes only
     */
    public function scopeActive($query)
    {
        return $query->where('stats', 1);
    }

    /**
     * Get process type badge color
     */
    public function getProcessTypeBadgeAttribute()
    {
        $types = [
            'create' => 'success',
            'update' => 'warning',
            'delete' => 'danger',
            'view' => 'info',
            'login' => 'primary',
            'logout' => 'secondary'
        ];

        return $types[strtolower($this->process_type)] ?? 'secondary';
    }

    /**
     * Get process type in Arabic
     */
    public function getProcessTypeArabicAttribute()
    {
        $types = [
            'create' => 'إضافة',
            'update' => 'تعديل',
            'delete' => 'حذف',
            'view' => 'عرض',
            'login' => 'تسجيل دخول',
            'logout' => 'تسجيل خروج'
        ];

        return $types[strtolower($this->process_type)] ?? $this->process_type;
    }
}

