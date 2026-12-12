<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImageRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view.employees', only: ['index']),
            new Middleware('permission:create.employees', only: ['create', 'store']),
            new Middleware('permission:edit.employees', only: ['edit', 'update']),
            new Middleware('permission:delete.employees', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        // $sortableColumns = ['employee_code', 'hire_date', 'created_at'];

        // $sort = in_array($request->query('sort'), $sortableColumns, true)
        //     ? $request->query('sort')
        //     : 'created_at';

        // $direction = strtolower($request->query('direction')) === 'asc' ? 'asc' : 'desc';

        // $perPage = in_array($request->query('per_page'), [5, 10, 15, 25, 50])
        //     ? (int) $request->query('per_page')
        //     : 10;

        // $employees = Employee::query()
        //     ->when($request->filled('search'), function ($query) use ($request) {
        //         $search = $request->query('search');

        //         $query->where(function ($query) use ($search) {
        //             $query->where('first_name', 'like', "%{$search}%")
        //                 ->orWhere('employee_code', 'like', "%{$search}%")
        //                 ->orWhere('last_name', 'like', "%{$search}%")
        //                 ->orWhere('email', 'like', "%{$search}%")
        //                 ->orWhere('phone_number', 'like', "%{$search}%");
        //         });
        //     })
        //     // ->orderBy($sort, $direction)
        //     ->paginate($perPage)
        //     ->onEachSide(1)
        //     ->withQueryString()

        $perPage = in_array((int) $request->query('per_page'), [5, 10, 15, 25, 50], true)
        ? (int) $request->query('per_page')
        : 10;

        $employees = Employee::query()
        ->with([
            'department:id,department_name',
            'position:id,position_name',
        ])
        ->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('employee_code', 'like', "%{$search}%");
            });
        })
        // ✅ Filters
        ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status'))
        )
        ->when($request->filled('position_id'), fn ($q) => $q->where('position_id', $request->query('position_id'))
        )
        ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->query('department_id'))
        )
        ->latest('hire_date')
        ->paginate($perPage)
        ->onEachSide(1)
        ->withQueryString();

        session(['employees_url' => $request->fullUrl()]);

        return view('employees.index', [
            'employees' => $employees,
            'positions' => Position::orderBy('position_name')->get(['id', 'position_name']),
            'departments' => Department::orderBy('department_name')->get(['id', 'department_name']),
            'statuses' => [
                'active' => 'Active',
                'on_leave' => 'On Leave',
                'resigned' => 'Resigned',
                'terminated' => 'Terminated',
            ],
        ]);

        // \Session::put('employee_url', $request->fullUrl());

        // return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = $this->getPositionAndDepartmentData();

        return view('employees.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreImageRequest $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],

            'gender' => ['nullable', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],

            'phone_number' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255', 'unique:employees,email'],
            'address' => ['nullable', 'string'],

            'hire_date' => ['required', 'date'],

            'department_id' => [
                'required',
                'exists:departments,id',
            ],

            'position_id' => [
                'required',
                'exists:positions,id',
            ],
            'status' => ['required', 'in:active,on_leave,resigned,terminated'],
        ]);

        if ($request->hasFile('profile_picture')) {
            $validated['profile_picture'] = $request
                ->file('profile_picture')
                ->store('employees', 'public');
        }

        // dd([
        //     'has_file' => $request->hasFile('profile_picture'),
        //     'file' => $request->file('profile_picture'),
        //     'mime' => $request->file('profile_picture')?->getMimeType(),
        //     'extension' => $request->file('profile_picture')?->extension(),
        // ]);

        // $latestEmployee = Employee::latest('id')->first();
        // $nextNumber = $latestEmployee ? $latestEmployee->id + 1 : 1;
        // $validated['employee_code'] = 'EMP-'.str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        // Employee::create($validated);

        \DB::transaction(function () use ($validated) {
            $employee = Employee::create($validated);

            $employee->employee_code = 'EMP'.str_pad(
                (string) $employee->id,
                4,
                '0',
                STR_PAD_LEFT
            );

            $employee->save();
        });

        return $this->redirectAfterSave('Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load(['department', 'position', 'documents']);

        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $data = $this->getPositionAndDepartmentData();

        return view('employees.edit', compact('employee') + $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreImageRequest $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],

            'gender' => ['nullable', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],

            'phone_number' => ['nullable', 'string', 'max:30'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('employees', 'email')->ignore($employee->id),
            ],
            'address' => ['nullable', 'string'],
            'hire_date' => ['required', 'date'],

            'department_id' => ['required', 'exists:departments,id'],
            'position_id' => [
                'required',
                'exists:positions,id',
            ],

            'status' => ['required', 'in:active,on_leave,resigned,terminated'],
        ]);

        if ($request->hasFile('profile_picture')) {
            $newPicture = $request->file('profile_picture')
            ->store('employees', 'public');

            // Delete the previous picture after storing the new one.
            if ($employee->profile_picture) {
                Storage::disk('public')->delete($employee->profile_picture);
            }

            $validated['profile_picture'] = $newPicture;
        }

        $employee->update($validated);

        return $this->redirectAfterSave('Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        // if ($employee->profile_picture) {
        //     Storage::disk('public')->delete($employee->profile_picture);
        // }

        $employee->delete();

        return $this->redirectAfterSave('Employee deleted successfully.');
    }

    private function redirectAfterSave(string $message)
    {
        return redirect(session('employee_url', route('employees.index')))
            ->with('success', $message);
    }

    private function getPositionAndDepartmentData()
    {
        $departments = Department::where('is_active', true)->get();
        $positions = Position::where('is_active', true)->get();

        return compact('departments', 'positions');
    }
}
