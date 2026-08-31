<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $code
 * @property string $token
 * @property string $status
 * @property int|null $product_id
 * @property Item|null $product
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['code', 'token', 'status', 'product_id'])]
class QrCode extends Model
{
    public const STATUS_UNUSED = 'unused';

    public const STATUS_ASSIGNED = 'assigned';

    public const STATUS_RETIRED = 'retired';

    protected $table = 'qr_codes';

    /**
     * Get the product (item) this QR code is associated with.
     *
     * @return BelongsTo<Item, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'product_id');
    }

    /**
     * Scope the query to QR codes with the given status.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeWithStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope the query to unused QR codes.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeUnused(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_UNUSED);
    }

    /**
     * Get the URL encoded by this QR code.
     */
    public function url(): string
    {
        return route('qrcode.show', $this->token);
    }

    /**
     * Get the URL of the QR image rendered for this code.
     */
    public function imageUrl(): string
    {
        return route('qrcode.image', $this->token);
    }
}
