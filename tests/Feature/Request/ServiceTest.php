<?php

use App\Mail\ApproveRequest;
use App\Models\Asset;
use App\Models\Brand;
use App\Models\Category;
use App\Services\RequestService;
use App\Models\Request;
use App\Models\Unit;
use Illuminate\Support\Facades\Mail;

(function () {
    $service = (new RequestService);

    test('request code generation', function () use ($service) {
        [$employee, $_, $department] = setup_employee();
        Auth::login($employee);

        // needed because generateCode depends on the current time
        $now = now();
        $this->travelTo($now);

        $code = $service->generateCode();
        $leaderlen = strlen($service::CODE_LEADER);
        $nowStr = $now->format('my');
        $this->assertEquals(substr($code, 0, $leaderlen), $service::CODE_LEADER);
        $this->assertEquals(
            substr($code, $leaderlen, strlen($department->code)),
            $department->code,
        );
        $this->assertEquals(
            substr(
                $code,
                $leaderlen + strlen($department->code),
                strlen($nowStr)
            ),
            $nowStr,
        );
        $recordCount = (int) substr(
            $code,
            $leaderlen + strlen($department->code) + strlen($nowStr)
        );
        $this->assertEquals(
            Request::query()->whereMonth('created_at', $now)->count(),
            $recordCount,
        );
    });

    test('sending a request for approval', function () use ($service) {
        [$employee, $super, $_] = setup_employee();
        Auth::login($employee);

        Mail::fake();
        $request = Request::factory()->state([
            'requester_id' => $employee->id,
            'current_approver_id' => $super->id,
        ])->makeOne();
        $service->sendForApproval($request);
        Mail::assertSent(ApproveRequest::class);
    });

    test('update request', function () use ($service) {
        [$employee, $super, $_] = setup_employee(
            models: [
                Brand::class,
                Unit::class,
                Category::class,
            ]
        );
        Auth::login($employee);

        // Initial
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
        $request = $service->storeDraft($assets, null);
        $this->assertNotEmpty($request->items->count());
        $this->assertEquals($assets, $request->items->map(fn($item) => (object) [
            'id' => $item->asset_id,
            'asset' => (object) [
                'amount' => $item->amount,
                'unit_id' => $item->unit_id,
            ],
        ])->toArray());

        // Update
        $assets = Asset::factory(5)->create()
            ->map(function ($e) {
                return (object) [
                    'id' => $e->id,
                    'asset' => (object) [
                        'amount' => fake()->randomDigitNotZero(),
                        'unit_id' => $e->unit_id,
                    ]
                ];
            })->toArray();
        $service->updateDraft($request, $assets, null);
        $this->assertEquals($assets, $request->fresh()->items->map(fn($item) => (object) [
            'id' => $item->asset_id,
            'asset' => (object) [
                'amount' => $item->amount,
                'unit_id' => $item->unit_id,
            ],
        ])->toArray());
    });

    test('storing request as draft', function () use ($service) {
        [$employee, $_, $_] = setup_employee(
            models: [
                Unit::class,
                Category::class,
                Brand::class,
            ]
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

        $service->storeDraft($assets, null, 0.0);

        $this->assertDatabaseCount('requests', 1);
    });

    test('send approval notification mail', function () use ($service) {
        [$employee, $_, $_] = setup_employee(
            models: [
                Unit::class,
                Category::class,
                Brand::class,
            ]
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
        Mail::fake();
        $service->send($assets, null, 0.0);
        Mail::assertSent(ApproveRequest::class);
        $this->assertDatabaseCount('requests', 1);
    });
})();
