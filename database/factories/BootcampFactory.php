<?php

namespace Database\Factories;

use App\Models\Bootcamp;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Bootcamp>
 */
class BootcampFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'description' => fake()->paragraph(),
            'category' => 'bisnis',
            'mentor_name' => fake()->name(),
            'start_date' => today()->addWeeks(2)->toDateString(),
            'end_date' => today()->addWeeks(2)->addDay()->toDateString(),
            'format' => 'offline',
            'location' => 'Klaten Shelter 89, Jakarta',
            'max_participants' => 20,
            'fee' => 0,
            'is_free' => true,
            'status' => 'open',
        ];
    }

    public function paid(int $fee = 150000): static
    {
        return $this->state(fn (): array => ['fee' => $fee, 'is_free' => false]);
    }
}
