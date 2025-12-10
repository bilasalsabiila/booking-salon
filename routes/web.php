<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirect dashboard berdasarkan role
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isStylist()) {
        return redirect()->route('stylist.dashboard');
    } else {
        return redirect()->route('user.services.index');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (untuk semua user yang login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('stylists', App\Http\Controllers\Admin\StylistController::class);
    Route::resource('services', App\Http\Controllers\Admin\ServiceController::class);
    Route::resource('schedules', App\Http\Controllers\Admin\ScheduleController::class);
    Route::resource('jadwalstylist', App\Http\Controllers\Admin\JadwalStylistController::class);

    Route::get('/bookings', [App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/approve', [App\Http\Controllers\Admin\BookingController::class, 'approve'])->name('bookings.approve');
    Route::patch('/bookings/{booking}/decline', [App\Http\Controllers\Admin\BookingController::class, 'decline'])->name('bookings.decline');
    Route::patch('/bookings/{booking}/complete', [App\Http\Controllers\Admin\BookingController::class, 'complete'])->name('bookings.complete');
    
    Route::get('/payments', [App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::patch('/payments/{payment}/confirm', [App\Http\Controllers\Admin\PaymentController::class, 'confirm'])->name('payments.confirm');
});

// Stylist Routes
Route::prefix('stylist')->middleware(['auth', 'stylist'])->name('stylist.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Stylist\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [App\Http\Controllers\Stylist\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\Stylist\ProfileController::class, 'update'])->name('profile.update');
    
    Route::get('/bookings', [App\Http\Controllers\Stylist\BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/start', [App\Http\Controllers\Stylist\BookingController::class, 'start'])->name('bookings.start');
    Route::patch('/bookings/{booking}/complete', [App\Http\Controllers\Stylist\BookingController::class, 'complete'])->name('bookings.complete');
    
    Route::get('/reviews', [App\Http\Controllers\Stylist\ReviewController::class, 'index'])->name('reviews.index');
});

Route::get('/jadwalstylist', 
    [App\Http\Controllers\Admin\JadwalStylistController::class, 'index']
)->name('jadwalstylist.index');

// User Routes
Route::prefix('user')->middleware(['auth', 'user.only'])->name('user.')->group(function () {
    Route::get('/services', [App\Http\Controllers\User\ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{service}', [App\Http\Controllers\User\ServiceController::class, 'show'])->name('services.show');
    
    Route::get('/cart', [App\Http\Controllers\User\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{service}', [App\Http\Controllers\User\CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cart}', [App\Http\Controllers\User\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [App\Http\Controllers\User\CartController::class, 'destroy'])->name('cart.destroy');
    
    Route::get('/booking/create', [App\Http\Controllers\User\BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [App\Http\Controllers\User\BookingController::class, 'store'])->name('booking.store');
    Route::get('/bookings', [App\Http\Controllers\User\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [App\Http\Controllers\User\BookingController::class, 'show'])->name('bookings.show');
    
    Route::post('/payment/{booking}', [App\Http\Controllers\User\PaymentController::class, 'process'])->name('payment.process');
    
    Route::post('/review/{booking}', [App\Http\Controllers\User\ReviewController::class, 'store'])->name('review.store');

    // API Routes untuk AJAX
    Route::prefix('api')->middleware('auth')->name('api.')->group(function () {
        Route::get('/schedules/available', [App\Http\Controllers\Api\ScheduleController::class, 'getAvailableSchedules'])->name('schedules.available');
        Route::get('/schedules/timeslots', [App\Http\Controllers\Api\ScheduleController::class, 'getTimeSlots'])->name('schedules.timeslots');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::get('/jadwal-stylist', 
        [App\Http\Controllers\Admin\JadwalStylistController::class, 'publicIndex']
    )->name('jadwalstylist.public');
});

require __DIR__.'/auth.php';