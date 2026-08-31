<?php

namespace App\Models;

use Database\Factories\FinancialTransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $finance_category_id
 * @property string $amount
 * @property Carbon $transaction_date
 * @property string $description
 * @property string|null $reference_number
 * @property string $payment_method
 * @property int|null $recorded_by
 * @property string|null $attachment
 * @property FinanceCategory|null $category
 * @property User|null $recorder
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'finance_category_id',
    'amount',
    'transaction_date',
    'description',
    'reference_number',
    'payment_method',
    'recorded_by',
    'attachment',
])]
class FinancialTransaction extends Model
{
    public const PAYMENT_CASH = 'cash';

    public const PAYMENT_BANK = 'bank';

    public const PAYMENT_MOBILE = 'mobile';

    public const PAYMENT_OTHER = 'other';

    protected $table = 'financial_transactions';

    /** @use HasFactory<FinancialTransactionFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    /**
     * Get the cost category this transaction belongs to.
     *
     * @return BelongsTo<FinanceCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(FinanceCategory::class, 'finance_category_id');
    }

    /**
     * Get the user who recorded this transaction.
     *
     * @return BelongsTo<User, $this>
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
