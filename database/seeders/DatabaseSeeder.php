<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Billing;
use App\Models\BillingItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(10)->create();

        Patient::factory()->count(10)->create();

        Doctor::factory()->count(10)->create();

        Appointment::factory()->count(10)->create();

        Billing::factory()
            ->count(10)
            ->create()
            ->each(function ($billing) {
                BillingItem::factory()->count(3)->create([
                    'billing_id' => $billing->id
                ]);
            });

        BillingItem::factory()->count(10)->create();
    }
}
