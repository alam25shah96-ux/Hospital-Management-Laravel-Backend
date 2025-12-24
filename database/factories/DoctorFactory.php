<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'image'          => $this->faker->imageUrl(300, 300, 'people', true, 'doctor'),
            'name'           => $this->faker->name(),
            'specialization' => $this->faker->randomElement([
                'Cardiologist', 'Neurologist', 'Dentist', 'Orthopedic',
                'Dermatologist', 'Gynecologist'
            ]),
            'visit_fee'      => $this->faker->randomFloat(2, 300, 1500),
            'floor'          => $this->faker->numberBetween(1, 5),
            'room_no'        => $this->faker->numberBetween(100, 500),
            'shift'          => $this->faker->randomElement(['Morning', 'Evening', 'Night']),
            'visit_time'     => $this->faker->randomElement([
                '9:00 AM - 12:00 PM',
                '12:00 PM - 3:00 PM',
                '3:00 PM - 6:00 PM',
            ]),
            'off_day'        => $this->faker->randomElement([
                'Friday', 'Saturday', 'Sunday', 'None'
            ]),
        ];
    }
}
