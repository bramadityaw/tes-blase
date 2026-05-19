<?php

namespace Database\Factories;

use App\Models\Asset;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Asset>
 */
class AssetFactory extends Factory
{
    protected $model = Asset::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'stock' => fake()->randomNumber(2, true),
            'name' => fake()->words(fake()->randomNumber(1, true), true),
            'brand_id' => fake()->randomElement(Brand::all())->id,
            'unit_id' => fake()->randomElement(Unit::all())->id,
            'category_id' => fake()->randomElement(Category::all())->id,
        ];
    }
}
