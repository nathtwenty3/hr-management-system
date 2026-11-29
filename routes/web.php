<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/test-success', function () {
//     return redirect()->back()->with('success', 'Success! Your action was completed successfully.');
// });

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

// Route::middleware(['auth', 'verified', 'prevent-back'])->group(function () {
//     Route::get('/dashboard', function () {
//         return auth()->user()->hasAnyRole(['admin', 'superadmin'])
//             ? redirect()->route('admin.dashboards')
//             : redirect()->route('employees.index');
//     })->name('dashboard');

//     // Employees
//     Route::get('/employees', function () {
//         return view('employees.index');
//     })->name('employees.index');

//     // Reports
//     Route::get('/reports', function () {
//         return view('reports.index');
//     })->name('reports.index');

// });

Route::middleware(['auth', 'verified', 'prevent-back'])->group(function () {
    Route::get('dashboard', function () {
        return view('dashboard');
    })
    ->name('dashboards');

    // Positions
    Route::resource('positions', PositionController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);

    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');

    Route::get('/employees', function () {
        return view('employees.index');
    })->name('employees.index');

    Route::get('/reports', function () {
        return view('reports.index');
    })->name('reports.index');
});

require __DIR__.'/auth.php';
