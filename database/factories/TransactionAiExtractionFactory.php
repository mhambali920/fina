<?php

namespace Database\Factories;

use App\Enums\AiExtractionSource;
use App\Enums\AiReviewStatus;
use App\Models\TransactionAiExtraction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TransactionAiExtraction>
 */
class TransactionAiExtractionFactory extends Factory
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
            'transaction_id' => null,
            'source' => fake()->randomElement(AiExtractionSource::cases())->value,
            'provider' => 'gemini',
            'model' => 'gemini-pro',
            'prompt' => fake()->optional()->sentence(),
            'original_content' => fake()->optional()->sentence(),
            'attachment_path' => fake()->optional()->filePath(),
            'extracted_payload' => [
                'type' => 'expense',
                'amount' => 100000,
                'transaction_date' => now()->toDateString(),
                'title' => 'Token listrik',
            ],
            'normalized_payload' => [
                'type' => 'expense',
                'amount' => 100000,
                'occurred_on' => now()->toDateString(),
                'title' => 'Token listrik',
            ],
            'confidence_score' => fake()->randomFloat(4, 0.5, 1),
            'review_status' => AiReviewStatus::Pending->value,
            'raw_ocr_text' => fake()->optional()->paragraph(),
            'error_message' => null,
            'reviewed_at' => null,
        ];
    }
}
