<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'permissions',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }

    /**
     * Check if role has all permissions
     */
    public function hasAllPermissions(): bool
    {
        return $this->permissions === 'all';
    }

    /**
     * Check if role can perform an action
     */
    public function can($action): bool
    {
        if ($this->permissions === 'all') {
            return true;
        }

        return $this->permissions === $action;
    }
}
