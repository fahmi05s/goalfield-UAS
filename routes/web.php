<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FieldController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FieldController as FrontendFieldController;
use App\Http\Controllers\ScheduleController as FrontendScheduleController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');
    Route::resource('admin/fields', FieldController::class)
        ->names('admin.fields');
    Route::resource('admin/schedules', ScheduleController::class)
        ->names('admin.schedules');

    Route::get('/admin/customers', [CustomerController::class, 'index'])
        ->name('admin.customers.index');

    Route::get('/admin/bookings', [AdminBookingController::class, 'index'])
        ->name('admin.bookings.index');

    Route::get('/admin/bookings/{id}', [AdminBookingController::class, 'show'])
        ->name('admin.bookings.show');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Route::delete('/profile', [ProfileController::class, 'destroy'])
    //     ->name('profile.destroy');

});

Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])
        ->name('cart.store');
    Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    Route::get('/checkout', [BookingController::class, 'checkout'])
        ->name('booking.checkout');
    Route::post('/checkout', [BookingController::class, 'store'])
        ->name('booking.store');
    Route::get('/reservasi', [BookingController::class, 'index'])
        ->name('booking.index');
});

Route::get('/lapangan', [FrontendFieldController::class, 'index'])->name('fields.index');
Route::get('/lapangan/{id}', [FrontendFieldController::class, 'show'])->name('fields.show');
Route::get('/jadwal', [FrontendScheduleController::class, 'index'])->name('schedules.index');



require __DIR__ . '/auth.php';
