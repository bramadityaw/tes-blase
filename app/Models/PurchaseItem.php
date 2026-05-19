<?php

namespace App\Models;

use App\Models\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property mixed $id
 * @property string $purchase_id
 * @property string $asset_id
 * @property int $amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Purchase|null $purchase
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem whereAssetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem wherePurchaseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem withoutTrashed()
 * @property string $price_per_unit
 * @property string $unit_id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem wherePricePerUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseItem whereUnitId($value)
 * @mixin \Eloquent
 */
class PurchaseItem extends Model
{
    /**
     * Gets the associated Purchase
     *
     * @return BelongsTo<Purchase,PurchaseItem>
     */
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
