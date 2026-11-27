<?php

namespace Database\Factories;

use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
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
            'nik' => fake()->unique()->numerify('3310############'),
            'full_name' => fake()->name(),
            'phone' => fake()->numerify('08##########'),
            'origin_city' => 'Klaten',
            'current_city' => 'Jakarta',
            'member_type' => 'warga',
            'status' => 'pending',
            'data_consent_at' => now(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (): array => ['status' => 'active', 'joined_at' => today()]);
    }
}
