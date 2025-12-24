<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'room_id',
        'admission_date',
        'status',
        'reason'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
{
    return $this->belongsTo(Doctor::class);
}

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
