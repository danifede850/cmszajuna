<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use Livewire\Livewire;
use Flux\Flux;
Route::get('/', function () {
    return view('pagerender', ['page' => 'Inicio']);
})->name('pagerender');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware(['auth'])->group(function () {
    // Editor
    Route::get('/dashboard/editor', function () {
        return view('dashboard.editor');
    })->name('dashboard.editor');
    
    // Gestor de Navegación
    Route::get('/dashboard/navbar', function () {
        return view('dashboard.navbar.index');
    })->name('dashboard.navbar');
    
    // Gestor de Archivos
    Route::get('/dashboard/file-manager', function () {
        return view('dashboard.file-manager');
    })->name('dashboard.file-manager');
});


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

Livewire::setUpdateRoute(function ($handle) {
    return Route::post('/cms/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get('/cms/livewire/livewire.js', $handle);
});

Flux::setScriptRoute(function ($handle) {
    return Route::get('/cms/flux/flux.js', $handle);
});

require __DIR__ . '/auth.php';
