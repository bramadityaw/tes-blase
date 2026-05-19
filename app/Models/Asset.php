<?php

namespace App\Models;

use App\Models\Model;
use Database\Factories\AssetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property mixed $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $name
 * @property string $price
 * @property int $stock
 * @property string $brand_id
 * @property string $unit_id
 * @property string $category_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PurchaseItem> $purchased
 * @property-read int|null $purchased_count
 * @method static \Database\Factories\AssetFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereBrandId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset withoutTrashed()
 * @property-read \App\Models\Brand $brand
 * @property-read \App\Models\Category $category
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UnitConversion> $conversions
 * @property-read int|null $conversions_count
 * @property-read \App\Models\Unit $unit
 * @mixin \Eloquent
 */
class Asset extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'brand_id',
        'unit_id',
        'category_id',
        'price',
    ];

    protected static function newFactory(): AssetFactory
    {
        return AssetFactory::new();
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * @return HasMany<PurchaseItem,Asset>
     */
    public function purchased(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function conversions(): HasMany
    {
        return $this->hasMany(UnitConversion::class);
    }

    public function addStock(float|int $amount, Unit|string $unit)
    {
        $this->editStock('+', $amount, $unit);
    }

    public function removeStock(float|int $amount, Unit|string $unit)
    {
        $this->editStock('-', $amount, $unit);
    }

    public function convertedAmount(float|int $amount, Unit|string $unit)
    {
        if ($this->conversions->count()) {
            $conversion = $this->conversions
                ->toQuery()
                ->where('to_id', $unit->id)->first();
            $factor = $conversion ? $conversion->factor : 1;
            return $amount * $factor;
        }
        return $amount;
    }

    protected function editStock(string $operand, float|int $amount, Unit|string $unit)
    {
        $unit = is_string($unit) ? Unit::find($unit) : $unit;

        if ($this->conversions->count()) {
            $amount = $this->convertedAmount($amount, $unit);
        }

        match ($operand) {
            '+' => $this->stock += $amount,
            '-' => $this->stock -= $amount,
        };

        $this->saveOrFail();
    }
}
