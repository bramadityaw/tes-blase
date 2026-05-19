<?php

use App\Models\Asset;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Supervisor;
use App\Models\Unit;
use App\Services\DepartmentService;
use App\Services\RequestService;
use Database\Seeders\AssignSupers;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\assertCount;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertNotEmpty;
use function PHPUnit\Framework\assertNotNull;

test('setting an employee\'s supervisor relation', function () {
    $super = Supervisor::factory()->createOne();
    $employee = Employee::factory()->createOne();
    $employee->supervisor()->associate($super);

    assertEquals($employee->supervisor->id, $super->id);
});

test('getting an employee\'s supervisor relation', function () {
    foreach (
        [
            UserSeeder::class,
            AssignSupers::class,
        ] as $seeder
    ) {
        $this->seed($seeder);
    }
    $employee = Employee::first();
    assertNotNull($employee->supervisor);
});

test('employee belongs in a department where they are registered', function () {
    foreach ([Unit::class, Category::class, Brand::class] as $model) {
        $model::query()->delete();
        $model::factory(5)->create();
    };
    Supervisor::factory()->create();

    $employee = Employee::factory()->createOne();
    $department = Department::factory()->create();
    (new DepartmentService)->registerUser($employee, $department);

    assertNotEmpty($employee->departments);
    assertCount(1, $employee->departments);
});

test('employee can retrieve requests that were made when they log in', function () {
    foreach ([Unit::class, Category::class, Brand::class] as $model) {
        $model::query()->delete();
        $model::factory(5)->create();
    };

    [$employee, $_, $_] = setup_employee(
        models: [Unit::class, Category::class, Brand::class]
    );
    Auth::login($employee);

    $assets = Asset::factory(10)->create()
        ->map(function ($e) {
            return (object) [
                'id' => $e->id,
                'asset' => (object) [
                    'amount' => fake()->randomDigitNotZero(),
                    'unit_id' => $e->unit_id,
                ]
            ];
        })->toArray();

    (new RequestService)->storeDraft($assets, null, 0.0);

    Auth::logout($employee);

    assertNotEmpty($employee->requests);
});
