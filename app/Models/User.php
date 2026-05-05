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
        'first_name',
        'last_name',
        'phone',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'email_verified_at',
        'reinitialized_password',
        'password_changed_at',
    ];
       
    protected $casts = [ 'is_active' => 'boolean',];

    protected $hidden = [
        'password',
        'remember_token',  ];

    protected function casts(): array
    {
        return [
            'email_verified_at'   => 'datetime',
            'password'            => 'hashed',
            'is_active'           => 'boolean',
            'reinitialized_password' => 'boolean',
            'password_changed_at'    => 'datetime',
        ];
    }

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
}