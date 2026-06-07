<?php

namespace Database\Factories;

use App\Enums\FinancialInsightSeverity;
use App\Models\Category;
use App\Models\FinancialInsight;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FinancialInsight>
 */
class FinancialInsightFactory extends Factory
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
            'severity' => fake()->randomElement(FinancialInsightSeverity::cases())->value,
            'title' => fake()->sentence(4),
            'summary' => fake()->paragraph(),
            'recommendation' => fake()->sentence(),
            'metrics' => [
                'spent' => fake()->randomFloat(2, 100000, 3000000),
                'budget' => fake()->randomFloat(2, 500000, 5000000),
            ],
            'source_model' => 'gemini-pro',
            'detected_at' => now(),
            'acknowledged_at' => null,
        ];
    }
}
