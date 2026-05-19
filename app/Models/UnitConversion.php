<?php

namespace App\Models;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property mixed $id
 * @property string $asset_id
 * @property string $from_id
 * @property string $to_id
 * @property string $factor
 * @property int $is_whole
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Unit $from
 * @property-read \App\Models\Unit $to
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion whereAssetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion whereFactor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion whereFromId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion whereIsWhole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion whereToId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UnitConversion withoutTrashed()
 * @mixin \Eloquent
 */
class UnitConversion extends Model
{
    use HasFactory;
    /**
     * Defines relationship between conversion
     * with original unit
     */
    public function to()
    {
        return $this->belongsTo(Unit::class, 'to_id');
    }

    /**
     * Defines relationship between conversion
     * with converted unit
     */
    public function from()
    {
        return $this->belongsTo(Unit::class, 'from_id');
    }

    /**
     * Gets the formatted conversion factor
     * according to the is_whole attribute
     *
     * @return string
     */
    public function getFactor(): string
    {
        if (! $this->is_whole) return number_format($this->factor, 2);
        return floor($this->factor) . '';
    }
}
