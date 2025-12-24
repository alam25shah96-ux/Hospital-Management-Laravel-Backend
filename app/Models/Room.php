<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'room_number',
        'type',
        'bed_capacity',
        'available_beds',
        'price_per_day',
        'status'
    ];
}
