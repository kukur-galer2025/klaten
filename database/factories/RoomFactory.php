<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_number' => fake()->unique()->bothify('?-##'),
            'name' => 'Kamar '.fake()->unique()->word(),
            'type' => 'single',
            'capacity' => 1,
            'price_per_night' => 100000,
            'price_per_month' => 1500000,
            'status' => 'available',
            'facilities' => 'AC, Wifi, Lemari',
            'floor' => 1,
            'is_active' => true,
        ];
    }

    public function shared(int $capacity = 6): static
    {
        return $this->state(fn (): array => ['type' => 'shared', 'capacity' => $capacity, 'price_per_night' => 60000]);
    }
}
