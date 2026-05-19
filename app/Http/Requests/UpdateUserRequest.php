<?php

namespace App\Http\Requests;

use App\Models\Department;
use App\UserRole;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends StoreUserRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_name' => ['required', 'string'],
            'full_name' => ['required', 'string'],
            'email' => ['required', 'email'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'super_id' => [
                Rule::requiredIf(function () {
                    foreach (Department::all() as $dep) {
                        if ($dep->head_id === Auth::user()->id) {
                            return false;
                        }
                    }
                    return true;
                }),
                Rule::exists('users', 'id')->where(function (Builder $query) {
                    $query->where('role', UserRole::Supervisor->value);
                }),
            ],
            'department_id' => ['exists:departments,id'],
            'active' => ['nullable'],
        ];
    }
}
