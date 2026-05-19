<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Supervisor;
use App\Services\DepartmentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    public function __construct(
        private DepartmentService $departmentService,
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('departments.index', [
            'departments' => Department::query()->paginate(10),
        ]);
    }

    /**
     * Display resources that match a given keyword.
     */
    public function search(Request $request): View
    {
        $query = $request->query('q');
        return view('departments.index', [
            'departments' => Department::searchFrom([
                'name',
            ], $query)->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): void
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): void
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $dep): View
    {
        $unassigned = Supervisor::query()
            ->whereNot('id', $dep->head_id)
            ->whereDoesntHave('departments')->get();
        $unassigned = $unassigned->merge(
            Employee::query()->whereDoesntHave('departments')->get()
        );
        return view('departments.show', [
            'department' => $dep,
            'unassigned' => $unassigned,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $dep): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $dep): void
    {
        //
    }

    public function registerUser(Request $request, Department $dep)
    {
        $validated = $request->validate([
            'user_id' => 'exists:users,id',
        ]);

        $this->departmentService->registerUser($validated['user_id'], $dep);

        return redirect()->route('department.show', $dep->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $dep): void
    {
        //
    }

    public function supervisors(Department $dep): JsonResponse
    {
        $supers[] = $dep->head;
        foreach ($dep->supervisors as $super) {
            $supers[] = $super;
        }
        return response()->json($supers);
    }
}
