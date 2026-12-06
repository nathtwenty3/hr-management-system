<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'stats' => $this->getOverviewStats(),
            'employeesByDept' => $this->getEmployeesByDepartment(),
            'employeesByPos' => $this->getEmployeesByPosition(),
            'departmentCounts' => $this->getDepartmentEmployeeCounts(),
        ]);
    }

    /**
     * Top-level summary cards.
     */

    /**
     * Employee count per department (for bar/pie chart).
     */
    private function getEmployeesByDepartment()
    {
        return Department::withCount('employees')
            ->orderByDesc('employees_count')
            ->get(['id', 'name']);
    }

    /**
     * Employee count per position (top 10).
     */
    private function getEmployeesByPosition()
    {
        return Position::withCount('employees')
            ->orderByDesc('employees_count')
            ->limit(10)
            ->get(['id', 'title']);
    }

    /**
     * Gender distribution (adjust column name if needed).
     */

    /**
     * Department breakdown with employee counts & positions used.
     */
    private function getDepartmentEmployeeCounts()
    {
        return Department::withCount('employees')
            ->with(['positions' => function ($q) {
                $q->withCount('employees');
            }])
            ->orderBy('name')
            ->get();
    }
}
