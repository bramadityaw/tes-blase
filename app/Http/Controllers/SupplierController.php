<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Gate;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    protected $rules = [
        'name' => ['required', 'string', 'max:255'],
        'address' => ['required', 'string'],
        'phone_no' => ['required', 'string', 'max:20'],
        'pic' => ['required', 'string', 'max:255'],
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', Supplier::class);
        return view('suppliers.index', [
            'suppliers' => Supplier::paginate(10),
        ]);
    }

    /**
     * Display resources that match a given keyword.
     */
    public function search(Request $request)
    {
        Gate::authorize('viewAny', Supplier::class);
        $query = $request->query('q');

        return view('suppliers.index', [
            'suppliers' => Supplier::searchFrom([
                'name',
                'address',
                'phone_no',
                'pic',
            ], $query)->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Supplier::class);
        return view('suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Supplier::class);

        $validated = $request->validate($this->rules);

        $supplier = new Supplier();
        foreach ($validated as $name => $value) {
            $supplier->$name = $value;
        }
        $supplier->saveOrFail();
        return redirect()->route('suppliers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        Gate::authorize('view', $supplier);
        return view('suppliers.show', [
            'supplier' => $supplier,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        Gate::authorize('update', $supplier);
        return view('suppliers.edit', [
            'supplier' => $supplier,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        Gate::authorize('update', $supplier);

        $validated = $request->validate($this->rules);

        foreach ($validated as $name => $value) {
            $supplier->$name = $value;
        }
        $supplier->saveOrFail();

        return redirect()->route('suppliers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->deleteOrFail();
        return redirect()->back();
    }
}
