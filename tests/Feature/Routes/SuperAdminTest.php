<?php

use App\Models\SuperAdmin;
use App\Models\Supplier;

test('superadmin can see all suppliers', function () {
    $superadmin = SuperAdmin::factory()->createOne();
    $response = $this->actingAs($superadmin)->get(route('suppliers.index'));
    $response->assertOk();
    $response->assertSeeText('Belum ada data');

    $suppliers = Supplier::factory(5)->createMany();
    $response = $this->actingAs($superadmin->fresh())->get(route('suppliers.index'));
    $response->assertOk();
    $response->assertDontSeeText('Belum ada data');
    $response->assertSeeTextInOrder($suppliers->map(fn($supplier) => $supplier->pic)->toArray());
});

test('superadmin can access supplier registration form', function () {
    $superadmin = SuperAdmin::factory()->createOne();
    $response = $this->actingAs($superadmin)->get(route('suppliers.create'));
    $response->assertOk();
});

test('superadmin can see a supplier\'s detailed information', function () {
    $superadmin = SuperAdmin::factory()
        ->createOne();
    $supplier = Supplier::factory()
        ->createOne();
    $response = $this
        ->actingAs($superadmin)
        ->get(route('suppliers.show', $supplier));
    $response->assertOk();
    $response->assertSeeTextInOrder(
        collect([
            'name',
            'pic',
            'phone_no',
            'address',
        ])->map(fn($attr) => $supplier->$attr)
            ->toArray()
    );
});
