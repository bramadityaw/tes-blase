<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UnitConversion>
 */
class UnitConversionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $is_whole = fake()->boolean();
        return [
            'is_whole' => $is_whole,
            'factor' => $is_whole
                ? fake()->randomDigitNotZero()
                : fake()->randomFloat(min: 1.0, max: 10.0),
        ];
    }
}
