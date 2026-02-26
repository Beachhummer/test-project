<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CarBookingController;
use App\Http\Controllers\CarController;
use Illuminate\Support\Facades\Route;

// Public
Route::view('/', 'landing');
Route::get('/book-a-car/{car}', [CarBookingController::class, 'show'])->name('book-a-car.show');

Route::post('/booking', [CarBookingController::class, 'index']);
Route::post('/book-a-car/{car}', [CarBookingController::class, 'store']);

// Admin
Route::view('/login', 'login');
Route::view('/admin', 'dashboard');

// Cars
Route::get('/admin/cars', [CarController::class, 'index'])->name('cars.list');
Route::get('/admin/create/car', [CarController::class, 'create']);
Route::get('/admin/update/car/{car}', [CarController::class, 'edit']);
Route::get('/admin/bookings', [BookingController::class, 'index'])->name('bookings');

Route::post('/admin/create/car', [CarController::class, 'store'])->name('car.store');
Route::post('/admin/update/car/{car}', [CarController::class, 'update'])->name('car.update');
Route::post('/admin/remove/car-image/{car}', [CarController::class, 'removeImage']);
