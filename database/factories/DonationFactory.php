<?php

namespace Database\Factories;

use App\Models\Donation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'donor_name' => fake()->name(),
            'donor_email' => fake()->safeEmail(),
            'type' => 'donasi',
            'amount' => 250000,
            'fund_category' => 'sosial',
            'payment_method' => 'transfer',
            'status' => 'pending',
            'is_anonymous' => false,
            'donated_at' => today()->toDateString(),
        ];
    }
}
