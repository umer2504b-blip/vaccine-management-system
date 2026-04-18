<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentRequest extends Model
{
    use HasFactory;

    protected $fillable = ['parent_id', 'details', 'status'];

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }
}
