<?php

use App\Models\Admin;
use App\Models\Asset;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Unit;
use App\Services\FileStorage;
use App\Services\PurchaseService;
use Illuminate\Http\UploadedFile;

test('recording a purchase increments stock', function () {
    foreach ([Unit::class, Category::class, Brand::class] as $model) {
        $model::query()->delete();
        $model::factory(5)->create();
    };

    Storage::fake();

    $file = UploadedFile::fake()->image('proof.png');

    $admin = Admin::factory()->create();

    $assets = Asset::factory(5)->createMany();
    $old_stocks = $assets->map(fn($asset) => $asset->stock);
    $prepped_assets = $assets->map(function ($asset) {
        return (object)[
            'asset' => (object)[
                'amount' => fake()->randomNumber(2, true),
                'price' => fake()->randomFloat(max: 10_000.0),
                'unit_id' => $asset->unit_id,
            ],
            'id' => $asset->id,
        ];
    })->toArray();
    Auth::login($admin);

    $service = new PurchaseService(new FileStorage);
    $purchase = $service->store($file, $prepped_assets);
    $new_stocks = $purchase->items->map(fn($item) => Asset::find($item->asset_id)->stock);

    $this->assertTrue($new_stocks->zip($old_stocks)->reduce(
        function (bool $carry, $item) {
            [$new, $old] = $item;
            return $carry && $old < $new;
        },
        true
    ));
});
