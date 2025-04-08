<?php

use Illuminate\Support\Facades\Route;
use App\Models\Page;
use Livewire\Volt\Volt;
use App\Http\Controllers\FileManagerController;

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
    
    // Gestor de archivos
    Route::get('/dashboard/filemanager', [FileManagerController::class, 'index'])->name('dashboard.filemanager');
});


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';
