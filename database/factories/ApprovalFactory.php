<?php

namespace Database\Factories;

use App\ApprovalStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Lottery;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Approval>
 */
class ApprovalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses  = ApprovalStatus::cases();
        return [
            'id' => Str::uuid(),
            'status' => $statuses[rand(0, count($statuses) - 1)],
            'email_sent_at' => null,
            'approved_at' => null,
            'rejected_at' => null,
            'approver_id' => null,
            'request_id' => null,
            'comment' => Lottery::odds(3, 17)
                ->winner(fn() => null)
                ->loser(fn() => fake()->text())
                ->choose(),

        ];
    }
}
