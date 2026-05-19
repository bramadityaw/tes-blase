<?php

namespace Database\Factories;

use App\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Lottery;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roles  = UserRole::cases();
        $gender = Lottery::odds(3, 7)
            ->winner(fn() => 'male')
            ->loser(fn() => 'female')
            ->choose();

        return [
            'id' => Str::uuid(),
            'super_id' => null,
            'full_name' => fake()->name($gender),
            'gender' => $gender,
            'user_name' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'role' => $roles[rand(0, count($roles) - 1)],
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
