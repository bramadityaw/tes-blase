<?php

namespace Database\Factories;

use App\Services\FileStorage;
use App\Services\PurchaseService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Purchase>
 */
class PurchaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $service = new PurchaseService(new FileStorage);
        return [
            'code' => $service->generateCode(),
            'proof_doc' => fake()->filePath(),
        ];
    }
}
