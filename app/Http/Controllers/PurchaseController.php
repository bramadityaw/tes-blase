<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Models\Asset;
use App\Models\Purchase;
use App\Services\PurchaseService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function __construct(
        protected PurchaseService $purchase,
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('purchases.index', [
            'purchases' => Purchase::query()->orderBy('created_at', 'desc')->paginate(10),
        ]);
    }

    public function search(Request $request)
    {
        $q = $request->query('q');
        $like = "%$q%";
        $query = Purchase::searchFrom(['code'], $like)
            ->orderBy('created_at', 'desc')
            ->orWhereHas('items', function (Builder $query) use ($like) {
                $query->whereHas('asset', function (Builder $query) use ($like) {
                    Asset::searchFrom(['name'], $like, $query);
                });
            });

        return view('purchases.index', [
            'purchases' => $query->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('purchases.create', [
            'assets' => Asset::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PurchaseRequest $request)
    {
        $proofFile = $request->file('proof');
        $purchasedAssets = json_decode($request->input('purchases'));
        $this->purchase->store($proofFile, $purchasedAssets);

        return response()->json([
            'route' => route('purchases.index')
        ], status: 302);
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        return view('purchases.show', [
            'purchase' => $purchase,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        //
    }
}
