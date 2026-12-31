<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/staff', [DashboardController::class, 'store'])->name('staff.store');

// No other routes: every other page shows Laravel's 404 error page.