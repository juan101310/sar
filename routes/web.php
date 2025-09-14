<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\AttendanceController;

// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin only routes
    Route::middleware('admin')->group(function () {
        Route::resource('vehicles', VehicleController::class);
        Route::resource('routes', RouteController::class);
        Route::resource('attendances', AttendanceController::class);
        
        // Custom vehicle routes
        Route::post('/vehicles/{vehicle}/assign-route', [VehicleController::class, 'assignRoute'])->name('vehicles.assign-route');
        Route::get('/vehicles/available', [VehicleController::class, 'getAvailableVehicles'])->name('vehicles.available');
        Route::post('/vehicles/{vehicle}/change-status', [VehicleController::class, 'changeStatus'])->name('vehicles.change-status');
        
        // Custom route routes
        Route::post('/routes/{route}/assign-lider', [RouteController::class, 'assignLider'])->name('routes.assign-lider');
        Route::post('/routes/{route}/change-status', [RouteController::class, 'changeStatus'])->name('routes.change-status');
        Route::get('/routes/available', [RouteController::class, 'getAvailableRoutes'])->name('routes.available');
    });
    
    // Lider only routes
    Route::middleware('lider')->group(function () {
        Route::get('/my-routes', [RouteController::class, 'myRoutes'])->name('routes.my');
        Route::get('/my-attendances', [AttendanceController::class, 'myAttendances'])->name('attendances.my');
    });
});
