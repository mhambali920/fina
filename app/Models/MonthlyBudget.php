<?php

namespace App\Models;

use Database\Factories\MonthlyBudgetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'category_id',
    'month',
    'amount',
    'alert_threshold_percent',
    'is_active',
    'notes',
])]
class MonthlyBudget extends Model
{
    /** @use HasFactory<MonthlyBudgetFactory> */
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
            'amount' => 'decimal:2',
            'alert_threshold_percent' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
