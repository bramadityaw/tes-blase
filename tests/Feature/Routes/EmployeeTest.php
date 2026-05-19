<?php

use App\Models\Admin;
use App\Models\Request;

test('employee can see their requests list', function () {
    [$employee, $_, $_] = setup_employee();
    $response = $this->actingAs($employee)->get(route('requests.index'));
    $response->assertOk();
    $response->assertSeeText('Belum ada data');

    $admin = Admin::factory()->createOne();
    $requests = Request::factory(5)->state([
        'requester_id' => $employee->id,
        'current_approver_id' => $admin->id,
    ])->createMany();

    $response = $this->actingAs($employee->fresh())->get(route('requests.index'));
    $response->assertOk();
    $response->assertDontSeeText('Belum ada data');
    $response->assertSeeTextInOrder($requests->map(fn($req) => $req->code)->toArray());

    foreach ($requests as $request) {
        $response = $this->actingAs($employee)->get(route('request.edit', $request));
        $response->assertOk();
        $response->assertSee($request->name);
    }
});

test('employee can access request creation form', function () {
    [$employee, $_, $_] = setup_employee();
    $response = $this->actingAs($employee)->get(route('requests.create'));
    $response->assertOk();
});

test('employee can see a request\'s information', function () {
    [$employee, $_, $_] = setup_employee();

    Auth::login($employee);
    $admin = Admin::factory()->createOne();
    $request = Request::factory()->state([
        'requester_id' => $employee->id,
        'current_approver_id' => $admin->id,
    ])->createOne();

    $response = $this->actingAs($employee->fresh())->get(route('request.show', $request));
    $response->assertOk();
    $response->assertSeeText($request->code);
});
