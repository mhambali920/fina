<?php

use App\Enums\AiExtractionSource;
use App\Enums\AiReviewStatus;
use App\Enums\FinancialInsightSeverity;
use App\Enums\TransactionType;
use App\Models\Account;
use App\Models\Category;
use App\Models\FinancialInsight;
use App\Models\MonthlyBudget;
use App\Models\Transaction;
use App\Models\TransactionAiExtraction;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('finance records can be persisted with ai metadata', function () {
    $user = User::factory()->create();
    $account = Account::factory()->for($user)->create();
    $category = Category::factory()->for($user)->create([
        'type' => TransactionType::Expense,
        'name' => 'Utilities',
        'slug' => 'utilities',
    ]);

    $transaction = Transaction::factory()
        ->for($user)
        ->for($account)
        ->for($category)
        ->expense()
        ->create([
            'amount' => 100000,
            'occurred_on' => '2026-06-06',
            'title' => 'Token listrik',
            'created_by_ai' => true,
            'metadata' => ['source' => 'natural_language_prompt'],
        ]);

    $extraction = TransactionAiExtraction::factory()
        ->for($user)
        ->for($transaction, 'transaction')
        ->create([
            'source' => AiExtractionSource::Text,
            'review_status' => AiReviewStatus::Accepted,
            'confidence_score' => 0.9500,
            'normalized_payload' => [
                'type' => 'expense',
                'category' => 'utilities',
                'amount' => 100000,
            ],
            'reviewed_at' => now(),
        ]);

    $budget = MonthlyBudget::factory()
        ->for($user)
        ->for($category)
        ->create([
            'month' => '2026-06-01',
            'amount' => 750000,
        ]);

    $insight = FinancialInsight::factory()
        ->for($user)
        ->for($category)
        ->create([
            'month' => '2026-06-01',
            'severity' => FinancialInsightSeverity::Warning,
            'title' => 'Utility spending is rising',
        ]);

    expect($transaction->refresh())
        ->type->toBe(TransactionType::Expense)
        ->amount->toBe('100000.00')
        ->created_by_ai->toBeTrue()
        ->metadata->toBe(['source' => 'natural_language_prompt']);

    expect($extraction->refresh())
        ->source->toBe(AiExtractionSource::Text)
        ->review_status->toBe(AiReviewStatus::Accepted)
        ->normalized_payload->toHaveKey('category', 'utilities');

    expect($user->transactions()->whereKey($transaction)->exists())->toBeTrue();
    expect($account->transactions()->whereKey($transaction)->exists())->toBeTrue();
    expect($category->monthlyBudgets()->whereKey($budget)->exists())->toBeTrue();
    expect($category->financialInsights()->whereKey($insight)->exists())->toBeTrue();
});

test('default finance categories can be seeded', function () {
    $this->seed(CategorySeeder::class);

    expect(Category::query()->where('is_system', true)->count())->toBe(14);
    expect(Category::query()->where('slug', 'utilities')->first())
        ->type->toBe(TransactionType::Expense);
});
