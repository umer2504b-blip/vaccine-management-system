<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['vaccine_id', 'age_in_months', 'dose_number'];

    public function vaccine()
    {
        return $this->belongsTo(Vaccine::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
