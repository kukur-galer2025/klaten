<?php

namespace Database\Factories;

use App\Models\NetworkContribution;
use App\Models\NetworkProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NetworkContribution>
 */
class NetworkContributionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'network_profile_id' => NetworkProfile::factory()->active(),
            'contributed_on' => today()->toDateString(),
            'activity' => 'Piket penerimaan tamu',
            'hours' => 4,
            'beneficiaries' => 5,
        ];
    }
}
