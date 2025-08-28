<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ZajunaLoginController;
use App\Http\Controllers\VideoStreamController;
use App\Http\Controllers\LocalFileController;
use Livewire\Livewire;
// Controladores comentados temporalmente (no existen)
// use App\Http\Controllers\Auth\LoginController;
// use App\Http\Controllers\Auth\ForgotPasswordController;
// use App\Http\Controllers\Auth\AccountController;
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

Route::view('dashboard', 'dashboard')
->middleware(['auth', 'verified'])
->name('dashboard');

// Redirección automática de dashboard a editor
Route::redirect('/dashboard', '/dashboard/editor', 301)
->middleware(['auth', 'verified']);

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
    Route::get('/dashboard/file-manager/{path?}', function ($path = '') {
        return view('dashboard.file-manager', ['path' => $path]);
    })->where('path', '.*')->name('dashboard.file-manager');
    
    // Panel de Administración
    Route::get('/dashboard/admin', function () {
        return view('dashboard.admin');
    })->name('dashboard.admin');
    
    // Historial de Actividades
    Route::get('/dashboard/activity-history', function () {
        return view('dashboard.activity-history');
    })->name('dashboard.activity-history');
    
    // Página de prueba para carga múltiple de imágenes
    Route::get('/test-upload', function () {
        return view('test-upload');
    })->name('test.upload');
    
    // Página de prueba para sincronización Manual + Playlist
    Route::get('/test-playlist', function () {
        return view('test-playlist');
    })->name('test.playlist');
    
    // Página de prueba para iconos Zajuna
    Route::get('/test-icons', function () {
        return view('test-icons');
    })->name('test.icons');
    
    // Página de prueba para streaming de video
    Route::get('/test-video-streaming', function () {
        return view('test-video-streaming');
    })->name('test.video.streaming');
    
    // Página de prueba para corrección de imágenes
    Route::get('/test-image-fix', function () {
        return view('test-image-fix');
    })->name('test.image.fix');
    
    // Página de prueba para colores de niveles
    Route::get('/test-niveles-colores', function () {
        return view('test-niveles-colores');
    })->name('test.niveles.colores');
    
    // Página de prueba para Choose File VideoSection
    Route::get('/test-video-choose-file', function () {
        return view('test-video-choose-file');
    })->name('test.video.choose.file');
    
    
    // Acceso a archivos locales (privados)
    Route::prefix('local-files')->name('local-file.')->group(function () {
        Route::get('/download/{filename}', [LocalFileController::class, 'download'])
            ->where('filename', '.*')
            ->name('download');
        Route::get('/serve/{filename}', [LocalFileController::class, 'serve'])
            ->where('filename', '.*')
            ->name('serve');
        Route::get('/list', [LocalFileController::class, 'list'])->name('list');
        Route::get('/info/{filename}', [LocalFileController::class, 'info'])
            ->where('filename', '.*')
            ->name('info');
    });
});

// Streaming de video (ruta pública)
Route::get('/video/stream/{disk}/{path}', [VideoStreamController::class, 'stream'])
    ->where('path', '.*')
    ->name('video.stream');


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
    Volt::route('settings/users', 'settings.users')->name('settings.users');
});

// Configuraciones personalizadas de Livewire comentadas temporalmente
Livewire::setUpdateRoute(function ($handle) {
    return Route::post('/cms/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get('/cms/livewire/livewire.js', $handle);
});

require __DIR__ . '/auth.php';

// --- Rutas de Login Zajuna ---
Route::post('/zajuna/login/student', [ZajunaLoginController::class, 'loginStudent'])->name('zajuna.login.student');

// --- Rutas de Página Principal y Dinámica (Definidas al final) ---

// Ruta para la página principal
Route::get('/', [PageController::class, 'showHomepage'])->name('homepage');

// Ruta dinámica para páginas (debe ser la última ruta web principal)
Route::get('/{pageSlug}', [PageController::class, 'show'])
    ->where('pageSlug', '[a-z0-9\\-]+') 
    ->name('page.show');

// Rutas de autenticación comentadas temporalmente (controladores no existen)
// Route::post('/login/user', [LoginController::class, 'userLogin'])->name('login.user');
// Route::post('/login/admin', [LoginController::class, 'adminLogin'])->name('admin.login');
// Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
// Route::get('/account/locked', [AccountController::class, 'showLockedForm'])->name('account.locked');