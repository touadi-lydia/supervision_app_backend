<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens ;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'email_verified_at',
        'two_factor_code',
        'two_factor_expires_at',
        'two_factor_enabled',
        'reinitialized_password',
        'password_changed_at',
    ];
       
    protected $casts = [ 'is_active' => 'boolean',];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_code',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'reinitialized_password' => 'boolean',
            'two_factor_expires_at' => 'datetime',
            'password_changed_at' => 'datetime',
        ];
    }

    // Helper methods for role checking
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isLaboDirector(): bool
    {
        return $this->role === 'labo_director';
    }

    public function isLaboAssistant(): bool
    {
        return $this->role === 'labo_assistant';
    }

    public function isSupervisor(): bool
    {
        return $this->role === 'supervisor';
    }
    
    public function researcher()
    {
        return $this->hasOne(Researcher::class);
    }

    // Two-factor authentication methods
    public function generateTwoFactorCode(): void
    {
        $this->timestamps = false;
        $this->two_factor_code = rand(100000, 999999);
        $this->two_factor_expires_at = now()->addMinutes(10);
        $this->save();
    }

    public function resetTwoFactorCode(): void
    {
        $this->timestamps = false;
        $this->two_factor_code = null;
        $this->two_factor_expires_at = null;
        $this->save();
    }
}