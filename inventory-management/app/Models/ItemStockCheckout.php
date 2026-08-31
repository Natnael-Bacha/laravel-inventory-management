<?php

namespace App\Models;

use Database\Factories\ItemStockCheckoutFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $qr_code_id
 * @property int $item_stock_id
 * @property int|null $approved_by
 * @property Carbon|null $checkout_date
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property ItemStock|null $itemStock
 * @property QrCode|null $qrCode
 * @property User|null $approver
 */
#[Fillable(['qr_code_id', 'item_stock_id', 'approved_by', 'checkout_date', 'notes'])]
class ItemStockCheckout extends Model
{
    /** @use HasFactory<ItemStockCheckoutFactory> */
    use HasFactory;

    protected $table = 'stock_checkouts';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'checkout_date' => 'datetime',
        ];
    }

    /**
     * Get the stock unit that was checked out.
     *
     * @return BelongsTo<ItemStock, $this>
     */
    public function itemStock(): BelongsTo
    {
        return $this->belongsTo(ItemStock::class, 'item_stock_id');
    }

    /**
     * Get the QR code that identified the stock being checked out.
     *
     * @return BelongsTo<QrCode, $this>
     */
    public function qrCode(): BelongsTo
    {
        return $this->belongsTo(QrCode::class, 'qr_code_id');
    }

    /**
     * Get the user who approved the checkout.
     *
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
