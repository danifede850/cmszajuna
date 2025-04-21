<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Ruta dinámica que captura el nombre de la página y llama a PageController@show
Route::get('/{pageName}', [PageController::class, 'show'])
    ->where('pageName', '[a-zA-Z0-9\-]+') // Opcional: restringir caracteres permitidos en el nombre/slug
    ->name('page.show');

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

require __DIR__ . '/auth.php';
