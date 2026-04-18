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
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function children()
    {
        return $this->hasMany(Child::class, 'parent_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'parent_id');
    }

    public function requests()
    {
        return $this->hasMany(ParentRequest::class, 'parent_id');
    }
}
