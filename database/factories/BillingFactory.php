<?php

namespace Database\Factories;

use App\Models\Billing;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class BillingFactory extends Factory
{
    protected $model = Billing::class;

    public function definition(): array
    {
        $subtotal = $this->faker->randomFloat(2, 500, 3000);
        $discount = $this->faker->randomFloat(2, 0, 200);
        $tax = $this->faker->randomFloat(2, 0, 300);
        $total_amount = $subtotal - $discount + $tax;

        return [
            'appointment_id' => Appointment::factory(),
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total_amount' => $total_amount,
            'payment_status' => $this->faker->randomElement(['pending', 'paid', 'cancelled']),
            'payment_method' => $this->faker->randomElement(['cash', 'card', 'mobile_banking']),
        ];
    }
}
