<?php

use App\Services\EmailService;
use App\Mail\ApproveRequest;
use App\Models\Approval;
use App\Models\Employee;
use App\Models\Request;
use App\Models\Supervisor;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

test('approval notification mail content', function () {
    $super = Supervisor::factory()->createOne();
    $employee = Employee::factory()->state([
        'super_id' => $super->id,
    ])->createOne();
    $dep = Department::factory()->createOne();
    (new DepartmentService())->registerUser($employee->id, $dep);
    Auth::login($employee);
    $request = Request::factory()->state([
        'requester_id' => $employee->id,
        'current_approver_id' => $super->id,
    ])->createOne();
    $approval = Approval::factory()->state([
        'approver_id' => $super->id,
        'request_id' => $request->id,
    ])->createOne();
    $mail = new ApproveRequest($employee, $super, $request, $approval);
    $mail->assertFrom(new Address(config('mail.from.address'), config('mail.from.name')));
    $mail->assertTo($super->email);
});

test('send email notification to approver', function () {
    $super = Supervisor::factory()->createOne();
    $employee = Employee::factory()->state([
        'super_id' => $super->id,
    ])->createOne();
    $dep = Department::factory()->createOne();
    (new DepartmentService())->registerUser($employee->id, $dep);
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
    $mailer = new EmailService();
    $mailer->notifyApproval($request, $approval);
    Mail::assertSent(ApproveRequest::class);
});
