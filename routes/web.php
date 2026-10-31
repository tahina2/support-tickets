<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::resource('tickets', TicketController::class);
});

require __DIR__.'/settings.php';
