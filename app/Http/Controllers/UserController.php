<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('users', [
            'users' => User::query()->paginate(10),
        ]);
    }

    /**
     * Display resources that match a given keyword.
     */
    public function search(Request $request)
    {
        $query = $request->query('q');

        return view('users', [
            'users' => User::searchFrom([
                'full_name',
                'user_name',
                'role',
                'email',
            ], $query)
                ->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->except('department_id');
        $user = new User();
        $user->fill($data);
        $user->is_active = true;

        DB::table('department_user')->insert([
            'user_id' => $user->id,
            'department_id' => $request->get('department_id'),
        ]);

        if (! $user->save()) {
            abort(500);
        }

        return redirect()->route('users');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('users.show', [
            'user' => $user->into(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        try {
            $dep = $user->into()->departments()->first();
        } catch (\Exception $e) {
            $dep = null;
        }
        return view('users.edit', [
            'user' => $user,
            'dep' => $dep?->id,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->except(['department_id', 'active']);
        $user->fill($data);
        $user->is_active = $request->get('active') ? true : false;

        DB::table('department_user')->upsert([
            'user_id' => $user->id,
            'department_id' => $request->get('department_id'),
        ], ['user_id', 'department_id']);

        if (! $user->save()) {
            abort(500);
        }

        return redirect()->route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
