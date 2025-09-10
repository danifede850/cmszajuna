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

// Dashboard principal - redirige según permisos
Route::get('dashboard', function () {
    $user = auth()->user();
    
    // Refrescar el usuario y sus relaciones para asegurar que los permisos estén actualizados
    $user->refresh();
    $user->load('roles', 'permissions');
    
    // Log para debug
    \Log::info('Dashboard access attempt', [
        'user' => $user->email,
        'roles' => $user->roles->pluck('name')->toArray(),
        'can_view_dashboard' => $user->can('view_dashboard'),
        'can_edit_content' => $user->can('edit_content')
    ]);
    
    if ($user->can('view_dashboard') || $user->can('edit_content')) {
        return redirect()->route('dashboard.editor');
    } else {
        return redirect()->route('user.welcome');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Editor - Solo admin y editor
    Route::get('/dashboard/editor', function () {
        return view('dashboard.editor');
    })->middleware('permission:edit_content')->name('dashboard.editor');
    
    // Gestor de Navegación - Solo admin y editor
    Route::get('/dashboard/navbar', function () {
        return view('dashboard.navbar.index');
    })->middleware('permission:manage_pages')->name('dashboard.navbar');
    
    // Gestor de Archivos - Solo admin y editor
    Route::get('/dashboard/file-manager/{path?}', function ($path = '') {
        return view('dashboard.file-manager', ['path' => $path]);
    })->where('path', '.*')->middleware('permission:manage_files')->name('dashboard.file-manager');
    
    // Panel de Administración - Solo admin
    Route::get('/dashboard/admin', function () {
        return view('dashboard.admin');
    })->middleware('permission:manage_users')->name('dashboard.admin');
    
    // Historial de Actividades - Solo admin y editor  
    Route::get('/dashboard/activity-history', function () {
        return view('dashboard.activity-history');
    })->middleware('permission:view_dashboard')->name('dashboard.activity-history');
    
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

    // Perfil - Solo admin y editor pueden editar perfil
    Volt::route('settings/profile', 'settings.profile')
        ->middleware('permission:edit_profile')
        ->name('settings.profile');
    
    // Contraseña - Solo admin y editor pueden cambiar contraseña    
    Volt::route('settings/password', 'settings.password')
        ->middleware('permission:change_password')
        ->name('settings.password');
    
    // Apariencia - Solo admin y editor
    Volt::route('settings/appearance', 'settings.appearance')
        ->middleware('permission:edit_content')
        ->name('settings.appearance');
    
    // Gestión de usuarios - Solo admin
    Volt::route('settings/users', 'settings.users')
        ->middleware('permission:manage_users')
        ->name('settings.users');
});

// Configuraciones personalizadas de Livewire comentadas temporalmente
// Estas rutas causan conflicto con las rutas por defecto de Livewire
/*
Livewire::setUpdateRoute(function ($handle) {
    return Route::post('/cms/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get('/cms/livewire/livewire.js', $handle);
});
*/

require __DIR__ . '/auth.php';

// --- Ruta de Diagnóstico Livewire ---
Route::get('/test-livewire', function () {
    return view('test-livewire');
})->name('test.livewire');

// --- Página de bienvenida para usuarios sin permisos ---
Route::get('/bienvenido', function () {
    return view('user-welcome');
})->middleware('auth')->name('user.welcome');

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