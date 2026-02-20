<?php

use Illuminate\Support\Facades\Route;

// Public
Route::view('/', 'landing');

// Admin
Route::view('/login', 'login');
Route::view('/dashboard', 'dashboard');
