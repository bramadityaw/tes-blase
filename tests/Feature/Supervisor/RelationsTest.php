<?php

use App\Models\Approval;
use App\Models\Employee;
use App\Models\Request;
use App\Models\Supervisor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

test('subordinates relation', function () {
    $super = Supervisor::factory()->createOne();
    expect($super->subordinates()->get())->toBeEmpty();

    $count = fake()->randomDigitNotZero();
    $employees = Employee::factory($count)->create();

    foreach ($employees as $employee) {
        $super->subordinates()->save($employee);
    }

    $this->assertDatabaseCount('users', 1 + $count);

    expect($super->subordinates)->not->toBeEmpty();
    expect(count($super->subordinates))->toEqual($count);
});

test('approvals relation', function () {
    [$employee, $super, $dep] = setup_employee();
    Auth::login($employee);

    expect($super->approvals()->get())->toBeEmpty();

    $request = Request::factory()->state([
        'requester_id' => $employee->id,
        'current_approver_id' => $super->id,
    ])->createOne();

    $count = fake()->randomDigitNotZero();
    $approvals = Approval::factory($count)->state([
        'approver_id' => $super->id,
        'request_id' => $request->id,
    ])->create();

    foreach ($approvals as $approval) {
        $super->approvals()->save($approval);
    }

    expect($super->approvals)->not->toBeEmpty();
    expect(count($super->approvals))->toEqual($count);
});
