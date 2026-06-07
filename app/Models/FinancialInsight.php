<?php

namespace App\Models;

use App\Enums\FinancialInsightSeverity;
use Database\Factories\FinancialInsightFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'category_id',
    'month',
    'severity',
    'title',
    'summary',
    'recommendation',
    'metrics',
    'source_model',
    'detected_at',
    'acknowledged_at',
])]
class FinancialInsight extends Model
{
    /** @use HasFactory<FinancialInsightFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'month' => 'date',
            'severity' => FinancialInsightSeverity::class,
            'metrics' => 'array',
            'detected_at' => 'datetime',
            'acknowledged_at' => 'datetime',
        ];
    }
}
