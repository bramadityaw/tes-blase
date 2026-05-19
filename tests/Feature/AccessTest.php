<?php

use App\Models\Admin;
use App\Models\Employee;
use App\Models\Supervisor;

test('admin can access all master data administration routes', function () {
    $admin = Admin::factory()->create();
    foreach (
        [
            'units',
            'brands',
            'categories',
            'assets',
        ] as $i => $route
    ) {
        $request = $this->actingAs($admin)->get(route($route . '.index'));
        $request->assertOk();
    }
});

test('only admin can access master data administration routes', function () {
    $emp = Employee::factory()->create();
    $sup = Supervisor::factory()->create();
    foreach (
        [
            'departments',
            'units',
            'brands',
            'categories',
            'assets',
        ] as $i => $route
    ) {
        collect([$emp, $sup])->each(function ($e) use ($route) {
            $request = $this->actingAs($e)->get(route($route . '.index'));
            $request->assertUnauthorized();
        });
    }
});
