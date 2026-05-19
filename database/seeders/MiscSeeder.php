<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MiscSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (
            [
                Brand::class,
                Unit::class,
                Category::class,
                Supplier::class
            ] as $model
        ) {
            $model::query()->delete();
            $model::factory(5)->create();
        };
    }
}
