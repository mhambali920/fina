<?php

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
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
            'account_id' => Account::factory(),
            'category_id' => Category::factory(),
            'type' => fake()->randomElement(TransactionType::cases())->value,
            'amount' => fake()->randomFloat(2, 10000, 2500000),
            'occurred_on' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'title' => fake()->sentence(3),
            'merchant_name' => fake()->company(),
            'payment_method' => fake()->randomElement(['cash', 'debit_card', 'bank_transfer', 'e_wallet']),
            'reference_number' => fake()->optional()->numerify('TRX########'),
            'description' => fake()->optional()->sentence(),
            'notes' => fake()->optional()->sentence(),
            'is_recurring' => false,
            'created_by_ai' => fake()->boolean(35),
            'metadata' => [],
            'confirmed_at' => now(),
        ];
    }

    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TransactionType::Income->value,
        ]);
    }

    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TransactionType::Expense->value,
        ]);
    }
}
