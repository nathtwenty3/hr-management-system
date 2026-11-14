<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Route::get('/test-success', function () {
//     return redirect()->back()->with('success', 'Success! Your action was completed successfully.');
// });

// User Dashboard
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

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

Route::middleware(['auth', 'verified', 'prevent-back'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('departments', DepartmentController::class);

    // Positions
    Route::get('/positions', function () {
        return view('positions.index');
    })->name('positions.index');

    // Employees
    Route::get('/employees', function () {
        return view('employees.index');
    })->name('employees.index');

    // Users
    Route::get('/users', function () {
        return view('users.index');
    })->name('users.index');

    // Settings
    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings');
});

require __DIR__.'/auth.php';
