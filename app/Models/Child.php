<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    protected $fillable = ['parent_id', 'name', 'dob', 'gender', 'blood_group'];

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
