<?php

namespace App\Policies;

use App\Models\Request;
use App\Models\User;
use App\RequestStatus;
use App\UserRole;
use Illuminate\Auth\Access\Response;

class RequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): Response
    {
        return match ($user->role) {
            UserRole::Employee, UserRole::Supervisor => Response::allow(),
            default => Response::denyAsNotFound(),
        };
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Request $request): bool
    {
        return match ($user->role) {
            UserRole::Employee, UserRole::Supervisor => $request->requester_id === $user->id,
            default => false,
        };
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return match ($user->role) {
            UserRole::Employee, UserRole::Supervisor => true,
            default => false,
        };
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Request $request): bool
    {
        return match ($user->role) {
            UserRole::Admin, UserRole::SuperAdmin => true,
            UserRole::Employee, UserRole::Supervisor =>
            $request->requester_id == $user->id
                && $request->status === RequestStatus::Draft,
            default => false,
        };
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Request $request): bool
    {
        return match ($user->role) {
            UserRole::Admin, UserRole::SuperAdmin => true,
            UserRole::Employee, UserRole::Supervisor =>
            $request->requester_id == $user->id
                && $request->status === RequestStatus::Draft,
            default => false,
        };
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Request $request): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Request $request): bool
    {
        return false;
    }
}
