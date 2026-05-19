<?php

use App\Models\Admin;
use App\Models\Asset;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Purchase;
use App\Models\Unit;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('unit routes accessible by admin', function () {
    $admin = Admin::factory()->create();
    $response = $this->actingAs($admin)->get(route('units.index'));
    $response->assertOk();
    $response->assertSeeText('Belum ada data');
    $response = $this->actingAs($admin)->get(route('units.create'));
    $response->assertOk();

    Unit::query()->delete();
    $units = Unit::factory(5)->createMany();
    $response = $this->actingAs($admin)->get(route('units.index'));
    $response->assertOk();
    $response->assertDontSeeText('Belum ada data');
    $response->assertSeeTextInOrder($units->map(fn($m) => $m->name)->toArray());

    foreach ($units as $unit) {
        $response = $this->actingAs($admin)->get(route('unit.edit', $unit));
        $response->assertOk();
        $response->assertSee($unit->name);
    }
});

test('admin can store unit of measurement to database through the web', function () {
    $admin = Admin::factory()->create();
    $data = [
        'name' =>  fake()->word(),
    ];
    $response = $this->actingAs($admin)->post(route('units.store'), $data);
    $this->assertDatabaseHas('units', $data);
    $response->assertRedirectToRoute('units.index');
});

test('admin can update unit of measurement to database through the web', function () {
    $admin = Admin::factory()->create();
    $unit = Unit::factory()->create();
    $this->assertDatabaseHas('units', [
        'name' => $unit->name
    ]);
    $data = [
        'name' =>  fake()->word(),
    ];
    $response = $this->actingAs($admin)->put(route('unit.update', $unit), $data);
    $this->assertDatabaseHas('units', $data);
    $response->assertRedirectToRoute('units.index');
});

test('categories routes accessible by admin', function () {
    $admin = Admin::factory()->create();
    $response = $this->actingAs($admin)->get(route('categories.index'));
    $response->assertOk();
    $response->assertSeeText('Belum ada data');
    $response = $this->actingAs($admin)->get(route('categories.create'));
    $response->assertOk();

    $categories = Category::factory(5)->createMany();
    $response = $this->actingAs($admin)->get(route('categories.index'));
    $response->assertOk();
    $response->assertDontSeeText('Belum ada data');
    $response->assertSeeTextInOrder($categories->map(fn($m) => $m->name)->toArray());

    foreach ($categories as $category) {
        $response = $this->actingAs($admin)->get(route('category.edit', $category));
        $response->assertOk();
        $response->assertSee($category->name);
    }
});

test('admin can update category to database through the web', function () {
    $admin = Admin::factory()->create();
    $category = Category::factory()->create();
    $this->assertDatabaseHas('categories', [
        'name' => $category->name
    ]);
    $data = [
        'name' =>  fake()->word(),
    ];
    $response = $this->actingAs($admin)->put(route('category.update', $category), $data);
    $this->assertDatabaseHas('categories', $data);
    $response->assertRedirectToRoute('categories.index');
});

test('admin can store category to database through the web', function () {
    $admin = Admin::factory()->create();
    $data = [
        'name' =>  fake()->word(),
    ];
    $response = $this->actingAs($admin)->post(route('categories.store'), $data);
    $this->assertDatabaseHas('categories', $data);
    $response->assertRedirectToRoute('categories.index');
});

test('assets routes accessible by admin', function () {
    $admin = Admin::factory()->create();
    $response = $this->actingAs($admin)->get(route('assets.index'));
    $response->assertOk();
    $response->assertSeeText('Belum ada data');
    $response = $this->actingAs($admin)->get(route('assets.create'));
    $response->assertOk();

    $unit = Unit::factory()->create();
    $brand = Brand::factory()->create();
    $category = Category::factory()->create();
    $assets = Asset::factory(5)->state([
        'unit_id' => $unit->id,
        'brand_id' => $brand->id,
        'category_id' => $category->id,
    ])->createMany();
    $response = $this->actingAs($admin)->get(route('assets.index'));
    $response->assertOk();
    $response->assertDontSeeText('Belum ada data');
    $response->assertSeeTextInOrder($assets->map(fn($m) => $m->name)->toArray());

    foreach ($assets as $asset) {
        $response = $this->actingAs($admin)->get(route('asset.edit', $asset));
        $response->assertOk();
        $response->assertSee($asset->name);

        $response = $this->actingAs($admin)->get(route('asset.show', $asset));
        $response->assertOk();
        $response->assertSee($asset->name);
    }
});

test('brands routes accessible by admin', function () {
    $admin = Admin::factory()->create();
    $response = $this->actingAs($admin)->get(route('brands.index'));
    $response->assertOk();
    $response->assertSeeText('Belum ada data');
    $response = $this->actingAs($admin)->get(route('brands.create'));
    $response->assertOk();

    $brands = Brand::factory(5)->createMany();
    $response = $this->actingAs($admin)->get(route('brands.index'));
    $response->assertOk();
    $response->assertDontSeeText('Belum ada data');
    $response->assertSeeTextInOrder($brands->map(fn($m) => $m->name)->toArray());

    foreach ($brands as $brand) {
        $response = $this->actingAs($admin)->get(route('brand.edit', $brand));
        $response->assertOk();
        $response->assertSee($brand->name);
    }
});

test('admin can store brand to database through the web', function () {
    $admin = Admin::factory()->create();
    $data = [
        'name' =>  fake()->word(),
    ];
    $response = $this->actingAs($admin)->post(route('brands.store'), $data);
    $this->assertDatabaseHas('brands', $data);
    $response->assertRedirectToRoute('brands.index');
});

test('admin can update brand to database through the web', function () {
    $admin = Admin::factory()->create();
    $brand = Brand::factory()->create();
    $this->assertDatabaseHas('brands', [
        'name' => $brand->name
    ]);
    $data = [
        'name' =>  fake()->word(),
    ];
    $response = $this->actingAs($admin)->put(route('brand.update', $brand), $data);
    $this->assertDatabaseHas('brands', $data);
    $response->assertRedirectToRoute('brands.index');
});

test('purchases routes accessible by admin', function () {
    $admin = Admin::factory()->create();
    $response = $this->actingAs($admin)->get(route('purchases.index'));
    $response->assertOk();
    $response->assertSeeText('Belum ada data');
    $response = $this->actingAs($admin)->get(route('purchases.create'));
    $response->assertOk();

    $purchases = Purchase::factory(5)->createMany();
    $response = $this->actingAs($admin)->get(route('purchases.index'));
    $response->assertOk();
    $response->assertDontSeeText('Belum ada data');
    $response->assertSeeTextInOrder($purchases->map(fn($m) => $m->code)->toArray());

    //    'show' route not yet implemented
    //
    //    foreach ($purchases as $purchase) {
    //        $response = $this->actingAs($admin)->get(route('purchases.show', $purchase));
    //        $response->assertOk();
    //        $response->assertSee($purchase->code);
    //    }
});

test('admin can store purchase to database through the web', function () {
    foreach ([Unit::class, Category::class, Brand::class] as $model) {
        $model::query()->delete();
        $model::factory(5)->create();
    };

    Storage::fake();

    $file = UploadedFile::fake()->image('proof.png');

    $admin = Admin::factory()->create();

    $assets = Asset::factory(5)->create()->map(function ($asset) {
        return (object)[
            'asset' => (object)[
                'amount' => fake()->randomNumber(2, true),
                'price' => fake()->randomFloat(max: 10_000.0),
                'unit_id' => $asset->unit_id,
            ],
            'id' => $asset->id,
        ];
    });
    $purchases = json_encode($assets);
    $data = [
        'proof' => $file,
        'purchases' => $purchases,
    ];

    $response = $this->actingAs($admin)->post(route('purchases.store'), $data);
    $response
        ->assertStatus(302)
        ->assertJson([
            'route' => route('purchases.index')
        ]);
});
