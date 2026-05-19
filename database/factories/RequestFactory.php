<?php

namespace Database\Factories;

use App\Models\Request;
use App\RequestStatus;
use App\Services\RequestService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Lottery;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Request>
 */
class RequestFactory extends Factory
{
    protected $model = Request::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'requester_id' => null,
            'current_approver_id' => null,
            'status' => RequestStatus::Draft,
            'description' => Lottery::odds(1, 3)
                ->winner(fn() => null)
                ->loser(fn() => fake()->text())
                ->choose(),
            'code' => (new RequestService())->generateCode(),
        ];
    }
}
