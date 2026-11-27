<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\TrackingEventController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isCustomer()
        ? redirect()->route('home')
        : redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Customer Home
    Route::get('/home', \App\Http\Controllers\HomeController::class)->name('home');

    // Dashboard & 3D Globe Data (Admin & Operator only, Customer redirected to /home)
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/api/global-globe-shipments', function (\Illuminate\Http\Request $request) {
        return response()->json(\App\Http\Controllers\DashboardController::getGlobalShipmentData($request->user()));
    })->name('global.globe-shipments');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Shipments (Accessible by Admin, Operator, Customer; scoped by Policy)
    Route::resource('shipments', ShipmentController::class);
    Route::post('/shipments/{shipment}/tracking-events', [TrackingEventController::class, 'store'])
        ->name('shipments.tracking-events.store');
    Route::post('/shipments/{shipment}/exceptions', [ShipmentExceptionController::class, 'store'])
        ->name('shipments.exceptions.store');
    Route::put('/shipment-exceptions/{exception}', [ShipmentExceptionController::class, 'update'])
        ->name('shipment-exceptions.update');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Admin-only management
    Route::middleware('role:admin')->group(function () {
        Route::resource('carriers', CarrierController::class);
        Route::resource('locations', LocationController::class);
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'show'])->name('audit-logs.show');
    });
});

require __DIR__.'/auth.php';
