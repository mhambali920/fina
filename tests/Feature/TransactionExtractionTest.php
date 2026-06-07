<?php

use App\Ai\Agents\TransactionExtractor;
use App\Enums\AiExtractionSource;
use App\Models\TransactionAiExtraction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('guests are redirected from the transaction extraction page', function () {
    $response = $this->get(route('transactions.extract.create'));

    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the transaction extraction page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('transactions.extract.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('transactions/form')
            ->where('initialData', null)
        );
});

test('receipt attachment must be an image', function () {
    $user = User::factory()->create();
    $file = UploadedFile::fake()->create('receipt.pdf', 10, 'application/pdf');

    $this->actingAs($user)
        ->from(route('transactions.extract.create'))
        ->post(route('transactions.extract.store'), [
            'attachment' => $file,
        ])
        ->assertRedirect(route('transactions.extract.create'))
        ->assertSessionHasErrors('attachment');
});

test('transaction extraction requires text or an attachment', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('transactions.extract.create'))
        ->post(route('transactions.extract.store'))
        ->assertRedirect(route('transactions.extract.create'))
        ->assertSessionHasErrors(['content', 'attachment']);
});

test('successful ai extraction is recorded for review', function () {
    TransactionExtractor::fake([
        [
            'type' => 'expense',
            'amount' => 100000,
            'transaction_date' => '2026-06-06',
            'title' => 'Token listrik',
            'merchant_name' => 'PLN',
            'category' => 'utilities',
            'payment_method' => 'bank_transfer',
            'ai_metadata' => [
                'confidence_score' => 0.95,
                'ai_suggested_category' => 'utilities',
                'raw_ocr_text' => null,
            ],
        ],
    ])->preventStrayPrompts();

    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('transactions.extract.store'), [
            'content' => 'Beli token listrik 100 ribu kemarin',
        ])
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('transactions/form')
            ->where('initialData.category', 'utilities')
        );

    $extraction = TransactionAiExtraction::query()->sole();

    expect($extraction)
        ->user_id->toBe($user->id)
        ->source->toBe(AiExtractionSource::Text)
        ->confidence_score->toBe('0.9500')
        ->normalized_payload->toMatchArray([
            'type' => 'expense',
            'amount' => 100000,
            'occurred_on' => '2026-06-06',
            'category' => 'utilities',
        ]);
});
