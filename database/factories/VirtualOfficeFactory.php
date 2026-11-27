<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\VirtualOffice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VirtualOffice>
 */
class VirtualOfficeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'business_name' => fake()->company(),
            'business_type' => 'Kuliner',
            'plan' => 'basic',
            'monthly_fee' => 150000,
            'duration_months' => 3,
            'total_price' => 450000,
            'status' => 'pending',
        ];
    }
}
