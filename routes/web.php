<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\UserControler;
use App\Http\Controllers\ShortUrlRedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('employee', EmployeeController::class);
Route::resource('leave', LeaveController::class);

Route::patch('/leave/{id}/approve', [LeaveController::class, 'approve'])->name('leave.approve');
Route::patch('/leave/{id}/reject', [LeaveController::class, 'reject'])->name('leave.reject');

    // Route::get('employee/list', [EmployeeController::class, 'index'])->name('employee.index');
    // Route::get('employee', [EmployeeController::class, 'create'])->name('employee.create');
    // Route::post('employee', [EmployeeController::class, 'store'])->name('employee.store');

    // Route::get('leave/list', [EmployeeController::class, 'index'])->name('leave.index');
    // Route::get('leave', [EmployeeController::class, 'create'])->name('leave.create');
    // Route::post('leave', [EmployeeController::class, 'store'])->name('leave.store');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // custom routes

    // Auth Resolvable
    // Route::get('/r/{code}', [ShortUrlRedirectController::class, 'redirect'])
    //     ->name('short-url.redirect');



    // companies
    Route::resource('company', CompanyController::class);
    Route::resource('short-url', ShortUrlController::class);
});

// Publicly Resolvable
// Route::get('/pr/{code}', [ShortUrlRedirectController::class, 'publiclyRedirect'])
//     ->name('short-url.public')->middleware('throttle:60,1');

// Publicly Resolvable
Route::get('/r/{code}', [ShortUrlRedirectController::class, 'publiclyRedirect'])
    ->name('short-url.redirect')->middleware('throttle:60,1');


require __DIR__ . '/auth.php';
