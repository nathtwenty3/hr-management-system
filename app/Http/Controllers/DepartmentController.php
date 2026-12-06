<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class DepartmentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view.departments', only: ['index']),
            new Middleware('permission:create.departments', only: ['create', 'store']),
            new Middleware('permission:edit.departments', only: ['edit', 'update']),
            new Middleware('permission:delete.departments', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        // return response()->json([
        //     'departments' => $departments,
        // ]);

        // $search = request('search');
        // $departments = Department::query()
        //     ->when($search, function ($query, $search) {
        //         $query->where(function ($query) use ($search) {
        //             $query
        //             ->orWhere('department_name', 'like', "%{$search}%");
        //         });
        //         })
        //         ->latest()
        //         ->paginate(15)
        //         ->withQueryString();

        $perPage = in_array($request->query('per_page'), [5, 10, 15, 25, 50])
            ? (int) $request->query('per_page')
            : 10;

        // Sort
        $sortableColumns = ['department_name', 'id', 'is_active'];

        $sort = in_array($request->query('sort'), $sortableColumns) ? $request->query('sort') : 'department_name';
        $direction = strtolower($request->query('direction')) === 'desc' ? 'desc' : 'asc';

        // Search
        $departments = Department::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('department_name', 'like', '%'.$request->search.'%');
            })

            ->orderBy($sort, $direction)
            ->paginate($perPage)
            ->onEachSide(1)
            ->withQueryString();

        \Session::put('departments_url', $request->fullUrl());

        return view('departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_name' => ['required', 'string', 'max:255', 'unique:departments,department_name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Department::create($validated);

        $redirect = session('departments_url')
            ? redirect(session('departments_url'))
            : redirect()->route('departments.index');

        return $redirect
            ->with('success', 'Department created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        //  return view('departments.show', compact('department'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'department_name' => [
                'required',
                'string',
                'max:255',
                'unique:departments,department_name,'.$department->id,
            ],

            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $department->update($validated);

        // go to current url
        if (session('departments_url')) {
            return redirect(session('departments_url'))
                ->with('success', 'Department updated successfully.');
        }

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Cannot delete department with associated employees.');
        }

        $department->delete();

        return $this->redirectAfterSave('Department deleted successfully.');
    }

    private function redirectAfterSave(string $message)
    {
        return redirect(session('departments_url', route('departments.index')))
            ->with('success', $message);
    }
}
