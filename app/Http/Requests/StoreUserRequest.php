<?php

namespace App\Http\Requests;

use App\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = Auth::user();
        return $user->is_active && $user->role == UserRole::SuperAdmin->value;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => ['required', 'string'],
            'super_id' => [
                Rule::exists('users')->where(function (Builder $query) {
                    $query->where('role', UserRole::Supervisor);
                }),
            ],
            'department_id' => ['exists:departments,id'],
        ];
    }
}
