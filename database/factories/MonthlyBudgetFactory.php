<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\MonthlyBudget;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MonthlyBudget>
 */
class MonthlyBudgetFactory extends Factory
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
            'category_id' => Category::factory(),
            'month' => now()->startOfMonth()->toDateString(),
            'amount' => fake()->randomFloat(2, 500000, 5000000),
            'alert_threshold_percent' => 80,
            'is_active' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
