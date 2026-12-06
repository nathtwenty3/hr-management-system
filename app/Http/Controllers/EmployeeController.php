<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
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
        $sortableColumns = ['employee_code', 'hire_date', 'created_at'];
        $sort = in_array($request->query('sort'), $sortableColumns, true)
            ? $request->query('sort')
            : 'created_at';
        $direction = strtolower($request->query('direction')) === 'asc' ? 'asc' : 'desc';

        $perPage = in_array($request->query('per_page'), [5, 10, 15, 25, 50])
           ? (int) $request->query('per_page')
           : 10;

        return view('employees.index', [
            'employees' => Employee::query()
                ->when($request->filled('search'), function ($query) use ($request) {
                    $search = $request->query('search');

                    $query->where(function ($query) use ($search) {
                        $query->where('first_name', 'like', "%{$search}%")
                            ->orWhere('employee_code', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%");
                    });
                })
                ->orderBy($sort, $direction)
                ->paginate($perPage)
                ->withQueryString(),
        ]);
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code' => [
                'string',
                'max:50',
                'unique:employees,employee_code',
            ],

            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],

            'gender' => ['nullable'],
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
            'status' => ['nullable', 'boolean'],
        ]);

        $validated['status'] = $request->boolean('status');

        // 2. Generate the next employee_code
        $latestEmployee = Employee::latest('id')->first();
        $nextNumber = $latestEmployee ? $latestEmployee->id + 1 : 1;
        $validated['employee_code'] = 'EMP-'.str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        Employee::create($validated);

        return $this->redirectAfterSave('Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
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
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],

            'gender' => ['nullable'],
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

            'status' => ['nullable', 'boolean'],
        ]);

        $validated['status'] = $request->boolean('status');

        // dd($validated);

        $employee->update($validated);

        return $this->redirectAfterSave('Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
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
