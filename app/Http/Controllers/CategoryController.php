<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cats = Category::query()->paginate(10);
        return view('categories.index', [
            'categories' => $cats,
        ]);
    }

    /**
     * Display resources that match a given keyword.
     */
    public function search(Request $request)
    {
        $query = $request->query('q');
        return view('brands.index', [
            'brands' => Category::searchFrom([
                'name',
            ], $query),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string',],
        ]);

        Category::create($validated);

        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $cat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $cat)
    {
        return view('categories.edit', [
            'cat' => $cat,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $cat)
    {
        $validated = $request->validate([
            'name' => ['required', 'string',],
        ]);

        $cat->fill($validated);
        if ($cat->isDirty()) {
            $cat->save();
        }

        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $cat)
    {
        //
    }
}
