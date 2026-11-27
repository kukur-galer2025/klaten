<?php

namespace Database\Factories;

use App\Models\CoworkingReservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoworkingReservation>
 */
class CoworkingReservationFactory extends Factory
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
            'space_type' => 'meeting_room',
            'reservation_date' => today()->addDay()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 2,
            'capacity_needed' => 4,
            'total_price' => 150000,
            'status' => 'pending',
        ];
    }
}
