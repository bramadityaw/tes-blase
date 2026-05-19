<?php

use App\Mail\RequestApproved;
use App\Mail\RequestRejected;
use App\Models\Admin;
use App\Models\Approval;
use App\Models\Request;
use App\Services\ApprovalService;
use App\Support\Fmt;
use App\UserRole;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Lottery;

$service = new ApprovalService;
test('content of request approval mail', function () use ($service) {
    [$employee, $super, $_] = setup_employee();
    $approver = Lottery::odds(1, 2)
        ->winner(fn() => $super)
        ->loser(fn() => Admin::factory()->createOne())
        ->choose();
    Auth::login($employee);
    $request = Request::factory()->state([
        'requester_id' => $employee->id,
        'current_approver_id' => $approver->id,
    ])->createOne();
    $approval = Approval::factory()->state([
        'approver_id' => $approver->id,
        'request_id' => $request->id,
    ])->createOne();
    $approval = acted_approval('approve', $approval);

    $mail = new RequestApproved($approval);
    $mail->assertSeeInOrderInText([
        $approval->request->code,
        'Diterima',
        $approval->request->requester->full_name,
        match ($approver->role) {
            UserRole::Supervisor => 'Atasan Anda, ' . $approver->full_name,
            UserRole::Admin => 'Admin',
        },
        Fmt::tanggal(Carbon::parse($approval->email_sent_at)),
    ]);
});

test('content of request rejection mail', function () {
    [$employee, $super, $_] = setup_employee();
    Auth::login($employee);
    $approver = Lottery::odds(1, 2)
        ->winner(fn() => $super)
        ->loser(fn() => Admin::factory()->createOne())
        ->choose();
    $request = Request::factory()->state([
        'requester_id' => $employee->id,
        'current_approver_id' => $approver->id,
    ])->createOne();
    $approval = Approval::factory()->state([
        'approver_id' => $approver->id,
        'request_id' => $request->id,
    ])->createOne();
    $approval = acted_approval('reject', $approval);

    $mail = new RequestRejected($approval);
    $approver = $approval->request->currentApprover;
    $mail->assertSeeInOrderInText([
        $approval->request->code,
        'Ditolak',
        $approval->request->requester->full_name,
        match ($approver->role) {
            UserRole::Supervisor => 'Atasan Anda, ' . $approver->full_name,
            UserRole::Admin => 'Admin',
        },
        Fmt::tanggal(Carbon::parse($approval->email_sent_at)),
    ]);
});

test('send request approval mail', function () {
    [$employee, $super, $_] = setup_employee();
    Auth::login($employee);
    $request = Request::factory()->state([
        'requester_id' => $employee->id,
        'current_approver_id' => $super->id,
    ])->createOne();
    $approval = Approval::factory()->state([
        'approver_id' => $super->id,
        'request_id' => $request->id,
    ])->createOne();
    Mail::fake();

    (new ApprovalService)->act(
        $approval,
        'approve',
        Lottery::odds(1, 3)
            ->winner(fn() => '')
            ->loser(fn() => fake()->text())
            ->choose()
    );

    Mail::assertSent(RequestApproved::class, $employee->email);
});

test('send request rejection mail', function () {
    [$employee, $super, $_] = setup_employee();
    Auth::login($employee);
    $request = Request::factory()->state([
        'requester_id' => $employee->id,
        'current_approver_id' => $super->id,
    ])->createOne();
    $approval = Approval::factory()->state([
        'approver_id' => $super->id,
        'request_id' => $request->id,
    ])->createOne();
    Mail::fake();

    (new ApprovalService)->act(
        $approval,
        'reject',
        Lottery::odds(1, 3)
            ->winner(fn() => '')
            ->loser(fn() => fake()->text())
            ->choose()
    );

    Mail::assertSent(RequestRejected::class, $employee->email);
});
