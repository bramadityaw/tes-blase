<?php

use App\Models\Department;
use App\Models\Employee;
use App\Models\Supervisor;
use App\Services\DepartmentService;

use function Pest\Laravel\assertDatabaseHas;
use function PHPUnit\Framework\assertCount;

test('users can be registered with a model instance, their id as LazyUUID, and as a plain string', function () {
    $service = new DepartmentService;
    $user = Employee::factory()->createOne();
    $super = Supervisor::factory()->createOne();
    $dep = Department::factory()->state([
        'head_id' => $super->id,
    ])->createOne();
    $service->registerUser($user, $dep);
    $service->registerUser($user->id, $dep);
    $service->registerUser($user->id->toString(), $dep);

    assertDatabaseHas('department_user', [
        'user_id' => $user->id,
    ]);
    assertCount(1, $user->departments);
});
