<?php

namespace App\Models;

use Database\Factories\ItemStockFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $item_id
 * @property string $qr_code
 * @property string $amount
 * @property string $unit_cost
 * @property string|null $supplier
 * @property Carbon|null $received_date
 * @property string|null $received_by
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['item_id', 'qr_code', 'amount', 'unit_cost', 'supplier', 'received_date', 'received_by', 'status'])]
class ItemStock extends Model
{
    /** @use HasFactory<ItemStockFactory> */
    use HasFactory;

    protected $table = 'item_stock';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'received_date' => 'date',
        ];
    }

    /**
     * Get the item this stock unit belongs to.
     *
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
