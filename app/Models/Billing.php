<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'patient_id',
        'doctor_id',
        'subtotal',
        'discount',
        'tax',
        'total_amount',
        'payment_status',
        'payment_method',
    ];

//    public function billingItems()
// {
//     return $this->hasMany(BillingItem::class, 'billing_id');
// }


    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function items()
    {
        return $this->hasMany(BillingItem::class, 'billing_id');
    }
}
