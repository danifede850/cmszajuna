<?php

use Illuminate\Support\Facades\Route;
use App\Models\Page;
use Livewire\Volt\Volt;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('pagerender', ['page' => 'Inicio']);
})->name('pagerender');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard principal - usa el nuevo controlador
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Rutas para gestionar elementos de navegación desde el dashboard
    Route::delete('/dashboard/nav-items/{id}', [DashboardController::class, 'deleteNavItem'])->name('dashboard.nav-items.delete');
    Route::get('/dashboard/nav-items', [DashboardController::class, 'getNavItems'])->name('dashboard.nav-items.index');
});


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

require __DIR__ . '/auth.php';
