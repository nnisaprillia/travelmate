<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome');

Route::middleware(['auth', 'verified'])->group(function () {

    Volt::route('/dashboard', 'pages.dashboard')->name('dashboard');

    Route::view('/profile', 'profile')->name('profile');

    Route::middleware('admin')->prefix('admin')->group(function () {

        Volt::route('/dashboard', 'admin.dashboard')
            ->name('admin.dashboard');

        Volt::route('/destinations', 'admin.destinations.index')
            ->name('admin.destinations.index');

    });

});

require __DIR__.'/auth.php';