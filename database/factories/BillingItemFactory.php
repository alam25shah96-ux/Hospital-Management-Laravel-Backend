<?php

namespace Database\Factories;

use App\Models\Billing;
use App\Models\BillingItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class BillingItemFactory extends Factory
{
    protected $model = BillingItem::class;

    public function definition(): array
    {
        $price = $this->faker->randomFloat(2, 100, 1000);
        $quantity = $this->faker->numberBetween(1, 5);

        return [
            'billing_id' => Billing::factory(),
            'item_name' => $this->faker->randomElement([
                'Doctor Consultation',
                'Blood Test',
                'X-Ray',
                'Medicine Purchase',
                'Service Charge'
            ]),
            'item_type' => $this->faker->randomElement(['doctor_fee', 'lab_test', 'medicine', 'other']),
            'quantity' => $quantity,
            'price' => $price,
            'total' => $price * $quantity,
        ];
    }
}
