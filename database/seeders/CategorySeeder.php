<?php

namespace Database\Seeders;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            TransactionType::Expense->value => [
                ['name' => 'Groceries', 'icon' => 'shopping-cart', 'color' => '#16a34a'],
                ['name' => 'Dining', 'icon' => 'utensils', 'color' => '#f97316'],
                ['name' => 'Utilities', 'icon' => 'zap', 'color' => '#eab308'],
                ['name' => 'Transport', 'icon' => 'car', 'color' => '#0ea5e9'],
                ['name' => 'Health', 'icon' => 'heart-pulse', 'color' => '#ef4444'],
                ['name' => 'Entertainment', 'icon' => 'ticket', 'color' => '#8b5cf6'],
                ['name' => 'Shopping', 'icon' => 'shopping-bag', 'color' => '#ec4899'],
                ['name' => 'Education', 'icon' => 'book-open', 'color' => '#6366f1'],
                ['name' => 'Other Expense', 'icon' => 'circle-ellipsis', 'color' => '#64748b'],
            ],
            TransactionType::Income->value => [
                ['name' => 'Salary', 'icon' => 'briefcase-business', 'color' => '#059669'],
                ['name' => 'Business', 'icon' => 'store', 'color' => '#0891b2'],
                ['name' => 'Investment', 'icon' => 'chart-line', 'color' => '#2563eb'],
                ['name' => 'Gift', 'icon' => 'gift', 'color' => '#d946ef'],
                ['name' => 'Other Income', 'icon' => 'circle-plus', 'color' => '#64748b'],
            ],
        ];

        foreach ($categories as $type => $items) {
            foreach ($items as $index => $item) {
                Category::query()->updateOrCreate(
                    [
                        'user_id' => null,
                        'type' => $type,
                        'slug' => Str::slug($item['name']),
                    ],
                    [
                        'name' => $item['name'],
                        'icon' => $item['icon'],
                        'color' => $item['color'],
                        'sort_order' => $index + 1,
                        'is_system' => true,
                    ],
                );
            }
        }
    }
}
