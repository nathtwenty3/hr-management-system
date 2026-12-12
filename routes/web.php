<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Support\HomeRedirector;
use Illuminate\Support\Facades\Route;

Route::get('/test-success', function () {
    return redirect()->back()->with('info', 'Success! Your action was completed successfully.');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| HR Management
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified', 'prevent-back'])->group(function () {
    Route::get('dashboard', function () {
        if (!auth()->user()->can('view.dashboard')) {
            return redirect(HomeRedirector::for(auth()->user()));
        }

        return view('dashboard');
    })->name('dashboards.index');

    // Positions
    Route::resource('positions', PositionController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('employees', EmployeeController::class);

    Route::resource(
        'employees/{employee}/documents',
        EmployeeDocumentController::class
    )->names('employees.documents');

    Route::get(
        'employees/{employee}/documents/{document}/download',
        [EmployeeDocumentController::class, 'download']
    )->name('employees.documents.download');

    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');

    Route::get('/reports', function () {
        return view('reports.index');
    })->name('reports.index');
});

require __DIR__.'/auth.php';
