<?php

namespace App\Models;

use App\HasRole;
use App\UserRole;
use Database\Factories\SupervisorFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string|null $super_id
 * @property UserRole $role
 * @property string $user_name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $is_active
 * @property string $full_name
 * @property string|null $gender
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Approval> $approvals
 * @property-read int|null $approvals_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Employee> $subordinates
 * @property-read int|null $subordinates_count
 * @method static \Database\Factories\SupervisorFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereSuperId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor whereUserName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supervisor withoutTrashed()
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Department> $departments
 * @property-read int|null $departments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Request> $requests
 * @property-read int|null $requests_count
 * @property-read Supervisor|null $supervisor
 * @mixin \Eloquent
 */
class Supervisor extends Employee
{
    use HasRole;

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'role' => UserRole::Supervisor,
    ];

    private static function expected_role(): UserRole
    {
        return UserRole::Supervisor;
    }

    public function subordinates(): HasMany
    {
        return $this->hasMany(Employee::class, 'super_id', 'id');
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class, 'approver_id');
    }

    protected static function newFactory()
    {
        return SupervisorFactory::new();
    }
}
