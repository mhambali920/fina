<?php

namespace App\Models;

use App\Enums\AiExtractionSource;
use App\Enums\AiReviewStatus;
use Database\Factories\TransactionAiExtractionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'transaction_id',
    'source',
    'provider',
    'model',
    'prompt',
    'original_content',
    'attachment_path',
    'extracted_payload',
    'normalized_payload',
    'confidence_score',
    'review_status',
    'raw_ocr_text',
    'error_message',
    'reviewed_at',
])]
class TransactionAiExtraction extends Model
{
    /** @use HasFactory<TransactionAiExtractionFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source' => AiExtractionSource::class,
            'extracted_payload' => 'array',
            'normalized_payload' => 'array',
            'confidence_score' => 'decimal:4',
            'review_status' => AiReviewStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }
}
