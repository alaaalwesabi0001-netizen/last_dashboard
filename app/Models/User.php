<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'token_id',
        'role_id',
        'name',
        'phone',
        'email',
        'password',
        'stats',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'stats' => 'boolean',
    ];

    /**
     * Get the role that owns the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role && $this->role->permissions === 'all';
    }

    /**
     * Check if user is employee
     */
    public function isEmployee(): bool
    {
        return $this->role && $this->role->permissions === 'insert';
    }

    /**
     * Check if user is regular user
     */
    public function isRegularUser(): bool
    {
        return $this->role && $this->role->permissions === 'view';
    }

    /**
     * Check if user can perform an action
     */
    public function hasPermission($action): bool
    {
        if (!$this->role) {
            return false;
        }

        return $this->role->can($action);
    }

    /**
     * Check if user can manage requests (for Employee)
     */
    public function canManageRequests(): bool
    {
        return $this->isAdmin() || $this->isEmployee();
    }

    /**
     * Check if user can only add (for Employee in non-request sections)
     */
    public function canOnlyAdd(): bool
    {
        return $this->isEmployee();
    }

    /**
     * Check if user can only view
     */
    public function canOnlyView(): bool
    {
        return $this->isRegularUser();
    }
}
