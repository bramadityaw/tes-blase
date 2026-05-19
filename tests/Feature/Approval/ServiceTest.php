<?php

use App\ApprovalStatus;
use App\Events\RequestApproved;
use App\Events\RequestRejected;
use App\Exceptions\UnreachableException;
use App\Services\ApprovalService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Lottery;

$service = new ApprovalService;

test('rejecting a proposal', function () use ($service) {
    [$employee, $super, $_] = setup_employee();
    Auth::login($employee);

    $approval = make_approval($employee, $super);
    Event::fake();

    $service->act(
        $approval,
        'reject',
        Lottery::odds(1, 3)
            ->winner(fn() => '')
            ->loser(fn() => fake()->text())
            ->choose()
    );

    Event::assertDispatched(RequestRejected::class);

    $approval = $approval->fresh();
    $this->assertEquals($approval->status, ApprovalStatus::Rejected);
});

test('approving a proposal', function () use ($service) {
    [$employee, $super, $_] = setup_employee();
    Auth::login($employee);

    $approval = make_approval($employee, $super);

    Event::fake();

    $service->act(
        $approval,
        'approve',
        Lottery::odds(1, 3)
            ->winner(fn() => '')
            ->loser(fn() => fake()->text())
            ->choose()
    );

    Event::assertDispatched(RequestApproved::class);

    $approval = $approval->fresh();
    $this->assertEquals($approval->status, ApprovalStatus::Approved);
});

test('bogus action', function () use ($service) {
    [$employee, $super, $_] = setup_employee();
    Auth::login($employee);

    $approval = make_approval($employee, $super);

    $service->act(
        $approval,
        'bogus amogus',
        Lottery::odds(1, 3)
            ->winner(fn() => '')
            ->loser(fn() => fake()->text())
            ->choose()
    );
})->throws(UnreachableException::class);
