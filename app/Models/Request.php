<?php

namespace App\Models;

use App\Models\Model;
use App\RequestStatus;
use Database\Factories\RequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use RangeException;

use function PHPUnit\Framework\returnArgument;

/**
 * @property string $id
 * @property string $requester_id
 * @property string $current_approver_id
 * @property string $code
 * @property RequestStatus $status
 * @property string|null $description
 * @property int $level
 * @property int $approvals_left
 * @property string $price
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $currentApprover
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RequestItem> $items
 * @property-read int|null $items_count
 * @property-read \App\Models\User|null $requester
 * @method static \Database\Factories\RequestFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereApprovalsLeft($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereCurrentApproverId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereProposerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request withoutTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Request whereRequesterId($value)
 * @mixin \Eloquent
 */
class Request extends Model
{
    use SoftDeletes, HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => RequestStatus::class,
        ];
    }

    public function approval()
    {
        return $this->hasOne(Approval::class);
    }

    /**
     * Gets the associated request items
     *
     * @return HasMany<RequestItem,$this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(RequestItem::class);
    }

    /**
     * Gets the request's current approver
     *
     * @return HasOne<User, $this>
     */
    public function currentApprover()
    {
        return $this->hasOne(User::class, 'id', 'current_approver_id');
    }

    /**
     * Gets the user that made the request
     *
     * @return HasOne<User, $this>
     */
    public function requester()
    {
        return $this->hasOne(User::class, 'id', 'requester_id');
    }

    protected static function newFactory()
    {
        return RequestFactory::new();
    }
}
