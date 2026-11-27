<?php

namespace Database\Factories;

use App\Models\NetworkProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NetworkProfile>
 */
class NetworkProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => 'mentor',
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'organization' => fake()->company(),
            'position' => 'Praktisi',
            'expertise' => 'Pemasaran digital, Keuangan UMKM',
            'contribution_offer' => '2 sesi mentoring per bulan',
            'availability' => 'Sabtu pagi',
            'is_public' => true,
            'share_contact' => false,
            'status' => 'pending',
            'data_consent_at' => now(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (): array => ['status' => 'active', 'joined_at' => today()]);
    }

    public function volunteer(): static
    {
        return $this->state(fn (): array => ['type' => 'relawan', 'expertise' => 'Pendampingan pasien']);
    }

    public function partner(): static
    {
        return $this->state(fn (): array => [
            'type' => 'mitra',
            'name' => fake()->company(),
            'contact_person' => fake()->name(),
            'partner_category' => 'csr',
            'expertise' => null,
        ]);
    }
}
