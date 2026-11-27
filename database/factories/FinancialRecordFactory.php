<?php

namespace Database\Factories;

use App\Models\FinancialRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FinancialRecord>
 */
class FinancialRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => 'expense',
            'fund_category' => 'operasional',
            'category' => 'Utilitas',
            'description' => 'Tagihan listrik',
            'amount' => 500000,
            'status' => 'pending',
            'transaction_date' => today()->toDateString(),
            'recorded_by' => User::factory(),
        ];
    }
}
