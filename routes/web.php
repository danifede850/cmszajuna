<?php

use Illuminate\Support\Facades\Route;
use App\Models\Page;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('pagerender', ['page' => 'Inicio']);
})->name('pagerender');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/pages/{page}', function ($page) {
        $page = Page::where('id', $page)->first();
        return view('dashboard.page', ['page' => $page]);
    })->name('dashboard.page');

    // Editor
    Route::get('/dashboard/editor', function () {
        return view('dashboard.editor');
    })->name('dashboard.editor');
    
    // Gestor de Navegación
    Route::get('/dashboard/navbar', function () {
        return view('dashboard.navbar.index');
    })->name('dashboard.navbar');
});



Route::get('/slider', function () {
    return view('slider'); // Si usas Blade
});

Route::get('/menu', function () {
    return view('menu'); // Si usas Blade
});
Route::get('/VideoTwitterManager', function () {
    return view('VideoTwitterManager'); // Si usas Blade
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';
