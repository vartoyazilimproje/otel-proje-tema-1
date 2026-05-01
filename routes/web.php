<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\RoomNumberController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/odalar', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/odalar/{room}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('/hakkimizda-iletisim', [PageController::class, 'aboutContact'])->name('pages.about-contact');

Route::get('/rezervasyon/{room}', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/rezervasyon/{room}', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/odeme/{reference}', [ReservationController::class, 'payment'])->name('reservations.payment');
Route::get('/rezervasyon/onay/{reference}', [ReservationController::class, 'confirmation'])->name('reservations.confirmation');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('room-types', RoomTypeController::class)->except(['show']);
        Route::resource('room-numbers', RoomNumberController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::get('reservations/{reservation}', [AdminReservationController::class, 'show'])->name('reservations.show');
        Route::patch('reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');
    });
});
