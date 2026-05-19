<?php

namespace App\Services;

use App\Models\Department;
use App\Models\User;
use App\Exceptions\UnreachableException;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

class DepartmentService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function registerUser($user, Department $dep)
    {
        $id = match (true) {
            $user instanceof User => $user->id,
            $user instanceof LazyUuidFromString => $user->toString(),
            is_string($user) => $user,
            default => throw new UnreachableException($user),
        };
        DB::table('department_user')->upsert([
            'user_id' => $id,
            'department_id' => $dep->id,
        ], ['department_id', 'user_id']);
    }
}
