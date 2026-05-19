<?php

namespace App\Models;

use App\HasRole;
use App\UserRole;
use App\Models\User;
use Database\Factories\SuperAdminFactory;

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
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereSuperId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin whereUserName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperAdmin withoutTrashed()
 * @mixin \Eloquent
 */
class SuperAdmin extends User
{
    use HasRole;

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'role' => UserRole::SuperAdmin,
    ];

    private static function expected_role(): UserRole
    {
        return UserRole::SuperAdmin;
    }

    protected static function newFactory()
    {
        return SuperAdminFactory::new();
    }
}
