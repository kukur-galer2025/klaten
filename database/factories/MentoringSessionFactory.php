<?php

namespace Database\Factories;

use App\Models\MentoringSession;
use App\Models\NetworkProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MentoringSession>
 */
class MentoringSessionFactory extends Factory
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
            'network_profile_id' => NetworkProfile::factory()->active(),
            'topic' => 'Strategi pemasaran produk',
            'description' => 'Saya ingin belajar memasarkan produk keripik secara online.',
            'format' => 'online',
            'status' => 'requested',
        ];
    }

    public function scheduled(): static
    {
        return $this->state(fn (): array => [
            'status' => 'scheduled',
            'scheduled_at' => now()->addDays(3)->setTime(19, 0),
            'location' => 'https://meet.example.com/klaten',
        ]);
    }
}
