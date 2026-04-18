<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = ['parent_id', 'child_id', 'hospital_id', 'schedule_id', 'booking_date', 'status'];

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
