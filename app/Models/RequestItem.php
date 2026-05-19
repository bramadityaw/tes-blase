<?php

namespace App\Models;

use App\Models\Model;

/**
 * @property mixed $id
 * @property string $request_id
 * @property string $asset_id
 * @property int $amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Asset|null $asset
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem whereAssetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem whereRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem withoutTrashed()
 * @property string $unit_id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RequestItem whereUnitId($value)
 * @property-read \App\Models\Unit|null $unit
 * @mixin \Eloquent
 */
class RequestItem extends Model
{
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function convertedAmount()
    {
        return $this->asset->convertedAmount($this->amount, $this->unit);
    }
}
