<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'name',
        'specialization',
        'visit_fee',
        'floor',
        'room_no',
        'shift',
        'visit_time',
        'off_day',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
