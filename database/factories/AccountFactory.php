<?php

namespace Database\Factories;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $balance = fake()->randomFloat(2, 0, 25000000);

        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement(['Cash', 'BCA', 'Mandiri', 'GoPay', 'OVO']).' '.fake()->unique()->randomNumber(3),
            'type' => fake()->randomElement(['cash', 'bank', 'e_wallet', 'credit_card']),
            'currency' => 'IDR',
            'opening_balance' => $balance,
            'current_balance' => $balance,
            'is_default' => false,
        ];
    }
}
