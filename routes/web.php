<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminChildController;
use App\Http\Controllers\AdminVaccineController;
use App\Http\Controllers\AdminHospitalController;
use App\Http\Controllers\AdminScheduleController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminRequestController;

use App\Http\Controllers\ParentController;
use App\Http\Controllers\ParentChildController;
use App\Http\Controllers\ParentBookingController;
use App\Http\Controllers\ParentRequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Centralised redirect based on role
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('parent.dashboard');
    })->name('dashboard');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Reports
    Route::get('/reports/child-wise', [AdminController::class, 'childReport'])->name('reports.child-wise');
    Route::get('/reports/date-wise', [AdminController::class, 'dateReport'])->name('reports.date-wise');

    // CRUDs
    Route::resource('children', AdminChildController::class)->only(['index', 'destroy']);
    Route::resource('vaccines', AdminVaccineController::class)->except(['show']);
    Route::resource('hospitals', AdminHospitalController::class)->except(['show']);
    Route::resource('schedules', AdminScheduleController::class)->only(['index', 'create', 'store', 'destroy']);
    
    // Bookings & Requests
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::post('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    
    Route::get('requests', [AdminRequestController::class, 'index'])->name('requests.index');
    Route::post('requests/{parentRequest}/status', [AdminRequestController::class, 'updateStatus'])->name('requests.status');
});

// Parent Routes
Route::middleware(['auth', 'parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [ParentController::class, 'dashboard'])->name('dashboard');
    
    Route::resource('children', ParentChildController::class)->only(['index', 'create', 'store']);
    Route::resource('bookings', ParentBookingController::class)->only(['index', 'create', 'store']);
    Route::resource('requests', ParentRequestController::class)->only(['index', 'create', 'store']);
});

require __DIR__.'/auth.php';

