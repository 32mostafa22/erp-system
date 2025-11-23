<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'permissions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'permissions' => 'array',
        ];
    }

    public function isReception(): bool
    {
        return $this->role === 'reception';
    }

    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }

    public function isDoctor(): bool
    {
        return $this->role === 'doctor';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user has access to a specific permission
     */
    public function canAccess(string $permission): bool
    {
        // Admin has access to everything
        if ($this->isAdmin()) {
            return true;
        }

        // Get user permissions (default permissions based on role if not set)
        $permissions = $this->permissions ?? $this->getDefaultPermissions();

        return in_array($permission, $permissions) || in_array('*', $permissions);
    }

    /**
     * Get default permissions based on role
     */
    public function getDefaultPermissions(): array
    {
        return match($this->role) {
            'reception' => ['patients', 'lab_orders'],
            'technician' => ['samples', 'results'],
            'doctor' => ['validations', 'reports'],
            'admin' => ['patients', 'lab_orders', 'samples', 'results', 'validations', 'reports', 'accounting'],
            default => [],
        };
    }
}
