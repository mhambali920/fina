<?php

namespace App\Models;

use App\Enums\TransactionType;
use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'account_id',
    'category_id',
    'type',
    'amount',
    'occurred_on',
    'title',
    'merchant_name',
    'payment_method',
    'reference_number',
    'description',
    'notes',
    'is_recurring',
    'created_by_ai',
    'metadata',
    'confirmed_at',
])]
class Transaction extends Model
{
    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function aiExtractions(): HasMany
    {
        return $this->hasMany(TransactionAiExtraction::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'amount' => 'decimal:2',
            'occurred_on' => 'date',
            'is_recurring' => 'boolean',
            'created_by_ai' => 'boolean',
            'metadata' => 'array',
            'confirmed_at' => 'datetime',
        ];
    }
}
