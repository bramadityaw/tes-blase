<?php

namespace App\Models;

use App\ApprovalStatus;
use App\Models\Model;
use Database\Factories\ApprovalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property string $id
 * @property ApprovalStatus $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $email_sent_at
 * @property string|null $approved_at
 * @property string|null $rejected_at
 * @property string $approver_id
 * @property string $request_id
 * @property string|null $comment
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Database\Factories\ApprovalFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereApproverId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereEmailSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereRejectedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Approval withoutTrashed()
 * @property-read \App\Models\Request $request
 * @mixin \Eloquent
 */
class Approval extends Model
{
    use HasFactory;
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ApprovalStatus::class,
        ];
    }

    protected static function newFactory()
    {
        return ApprovalFactory::new();
    }

    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    public function isActionable(): bool
    {
        return $this->rejected_at === null && $this->approved_at === null;
    }
}
