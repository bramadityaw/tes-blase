<?php

namespace App;

use App\UserRole;
use Illuminate\Database\Eloquent\Builder;

trait HasRole
{
    abstract private static function expected_role(): UserRole;
    abstract protected static function addGlobalScope($scope, $implementation = null);
    protected static function booted(): void
    {
        static::addGlobalScope('role', function (Builder $builder) {
            $builder->where('role', static::expected_role());
        });
    }
}
