<?php

namespace Database\Factories;

use App\Models\Supervisor;
use App\Models\User;
use App\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Department>
 */
class DepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'code' => Str::upper(Str::random(3)),
            'name' => fake()->company(),
            'head_id' => User::where('role', UserRole::Supervisor)->inRandomOrder()->first()->id,
        ];
    }
}
