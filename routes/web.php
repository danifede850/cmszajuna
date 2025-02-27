<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/{page?}', function ($page = 'home') {
    return view('pagerender', ['page' => $page]);
})->name('pagerender');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/slider', function () {
    return view('slider'); // Si usas Blade
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';
