<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\UnitConversion;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssetController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('assets.index', [
            'assets' => Asset::query()->orderBy('created_at', 'desc')->paginate(10),
        ]);
    }

    /**
     * Display resources that match a given keyword.
     */
    public function search(Request $request): View
    {
        $q = $request->query('q');
        $like = '%' . $q . '%';
        $query = Asset::searchFrom(['name'], $q);

        foreach (
            [
                'unit',
                'brand',
                'category',
            ] as $relationship
        ) {
            $query = $query->orWhereHas($relationship, function (
                Builder $query
            ) use ($like) {
                $query->where('name', 'like', $like);
            });
        }

        return view('assets.index', [
            'assets' => $query->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $prev = $request->query('prev');
        if ($prev != null) {
            return view('assets.create', [
                'prevRoute' => $prev,
            ]);
        }
        return view('assets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $redirectRoute = $request->query('redirect') ?? 'assets.index';
        $validated = $request->validateWithBag('assets', [
            'name' => ['required'],
            'brand_id' => ['required', 'exists:brands,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
        ]);

        Asset::create($validated);

        return redirect()->route($redirectRoute);
    }

    /**
     * Display the specified resource.
     */
    public function show(Asset $asset): View | JsonResponse
    {
        $request = request();
        if ($request->ajax()) {
            if ($request->query('units')) {
                $units[] = [
                    'id' => $asset->unit_id,
                    'name' => $asset->unit->name,
                ];
                foreach (
                    $asset->conversions->map(fn($conv) => [
                        'id' => $conv->to_id,
                        'name' => $conv->to->name,
                    ]) as $conv
                ) {
                    $units[] = $conv;
                }
                return response()->json($units);
            }
            if ($request->query('conversions')) {
                return response()->json(
                    $asset->conversions->map(fn($conv) => [
                        'id' => $conv->to_id,
                        'name' => $conv->to->name,
                        'factor' => 0 + $conv->getFactor(),
                    ])
                );
            }

            return response()->json([
                'id' => $asset->id,
                'name' => $asset->name,
                'unit' => $asset->unit,
            ]);
        }

        return view('assets.show', [
            'asset' => $asset,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Asset $asset): View
    {
        return view('assets.edit', [
            'asset' => $asset,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $request->validateWithBag('assets', [
            'name' => ['required'],
            'brand_id' => ['required', 'exists:brands,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
        ]);

        $asset->fill($validated);

        if ($asset->isDirty()) {
            $asset->save();
        }

        return redirect()->route('assets');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asset $asset): void
    {
        //
    }

    /**
     * Add conversion of units
     */
    public function convertUnit(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $request->validate([
            'factor' => ['required', 'numeric', 'min:1'],
            'unit_id' => ['required', 'exists:units,id'],
        ]);

        $conversion = new UnitConversion();
        $conversion->asset_id = $asset->id;
        $conversion->from_id = $asset->unit_id;
        $conversion->to_id = $validated['unit_id'];
        $conversion->factor = $validated['factor'];
        $conversion->is_whole = is_int(0 + $validated['factor']);
        $conversion->saveOrFail();

        $next = $request->query('next');

        return $next ? redirect($next) : redirect()->route('asset.show', $asset);
    }
}
