<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    public function definition()
    {
        return [
            'patient_id' => Patient::factory(),
            'doctor_id'  => Doctor::factory(),
            'appointment_date' => $this->faker->date(),
            'appointment_time' => $this->faker->time(),
            'fees' => $this->faker->randomFloat(2, 300, 2000),
            'status' => $this->faker->randomElement(['pending','confirmed','cancelled','completed']),
        ];
    }
}
