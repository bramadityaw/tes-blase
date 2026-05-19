<?php

use App\Events\RequestApproved;
use App\Listeners\DecrementStock;
use App\Models\Asset;
use App\Models\RequestItem;
use App\Models\Unit;
use App\Models\UnitConversion;
use App\Services\RequestService;
use Database\Factories\UnitConversionFactory;
use Database\Seeders\MiscSeeder;
use Database\Seeders\UserSeeder;

test('approving a proposal decrements stock', function () {
    $this->seed([UserSeeder::class, MiscSeeder::class]);
    [$employee, $super, $_] = setup_employee();
    Auth::login($employee);

    $assets = Asset::factory(10)->createMany()
        ->map(function ($e) {
            return (object) [
                'id' => $e->id,
                'asset' => (object) [
                    'amount' => fake()->randomDigitNotZero(),
                    'unit_id' => $e->unit_id,
                ]
            ];
        })->toArray();
    Mail::fake();
    $request = (new RequestService)->send($assets);
    $approval = make_approval($employee, $super, $request);

    $old_stocks = $approval->request->items->map(fn($o) => $o->asset->stock);
    $approved = new RequestApproved($approval);

    $listener = new DecrementStock;
    $listener->handle($approved);
    $items = $approval->fresh()->request->items;

    $this->assertTrue($items->zip($old_stocks)->reduce(
        function (bool $carry, $item) {
            [$new, $old_stock] = $item;
            return $carry && $old_stock > $new->asset->stock;
        },
        true
    ));
});

test('approving a proposal with unit conversions decrements stock', function () {
    $this->seed([UserSeeder::class, MiscSeeder::class]);
    [$employee, $super, $_] = setup_employee();
    Auth::login($employee);

    $assets = Asset::factory(10)->createMany()
        ->map(function ($e) {
            $e->conversions()->save(
                UnitConversion::factory()
                    ->state([
                        'asset_id' => $e->id,
                        'from_id' => $e->unit_id,
                        'to_id' => Unit::query()
                            ->whereNot('id', $e->unit_id)->get()->random()->id,
                    ])
                    ->createOne()
            );
            return (object) [
                'id' => $e->id,
                'asset' => (object) [
                    'amount' => fake()->randomDigitNotZero(),
                    'unit_id' => $e->conversions->random()->to_id,
                ]
            ];
        })->toArray();
    Mail::fake();
    $request = (new RequestService)->send($assets);
    $approval = make_approval($employee, $super, $request);

    $old_stocks = $approval->request->items->map(fn($o) => $o->asset->stock);
    $approved = new RequestApproved($approval);

    $listener = new DecrementStock;
    $listener->handle($approved);
    $items = $approval->fresh()->request->items;

    $this->assertTrue($items->zip($old_stocks)->reduce(
        function (bool $carry, $item) {
            [$new, $old_stock] = $item;
            return $carry && $old_stock > $new->asset->stock;
        },
        true
    ));
});
