<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 dark:bg-zinc-900 min-h-screen">
    <!-- Navbar simple -->
    <nav class="bg-white dark:bg-zinc-800 shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-900 dark:text-zinc-100">
                        {{ config('app.name') }}
                    </h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <span class="text-sm text-gray-600 dark:text-zinc-400">
                            Hola, {{ auth()->user()->name }} ({{ auth()->user()->primary_identifier }})
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:text-red-800 dark:text-red-400">
                                Cerrar sesión
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-zinc-100 mb-4">
                ¡Bienvenido al Sistema!
            </h2>
            <p class="text-lg text-gray-600 dark:text-zinc-400">
                Tu cuenta está activa y funcionando correctamente.
            </p>
        </div>

        <!-- Información del usuario -->
        @auth
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                Información de tu cuenta
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300">Nombre</label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-zinc-100">{{ auth()->user()->name }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300">Email</label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-zinc-100">{{ auth()->user()->email }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300">Rol</label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-zinc-100">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-zinc-700 text-gray-800 dark:text-zinc-200">
                            {{ auth()->user()->roles->first()->name ?? 'Sin rol' }}
                        </span>
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300">Miembro desde</label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-zinc-100">{{ auth()->user()->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
        @endauth

        <!-- Información disponible -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                ¿Qué puedes hacer?
            </h3>
            
            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h4 class="text-sm font-medium text-gray-900 dark:text-zinc-100">Explorar contenido público</h4>
                        <p class="text-sm text-gray-600 dark:text-zinc-400">Navega por todas las páginas y contenido disponible para usuarios.</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h4 class="text-sm font-medium text-gray-900 dark:text-zinc-100">Acceso a recursos educativos</h4>
                        <p class="text-sm text-gray-600 dark:text-zinc-400">Consulta materiales, videos y documentos disponibles.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enlaces rápidos -->
        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-200 mb-4">
                Enlaces útiles
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('homepage') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-blue-700 dark:text-blue-300 bg-blue-100 dark:bg-blue-800 hover:bg-blue-200 dark:hover:bg-blue-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Ir al inicio
                </a>
                
                <span class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-zinc-600 text-sm font-medium rounded-md text-gray-500 dark:text-zinc-400 bg-gray-100 dark:bg-zinc-700 cursor-not-allowed">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Panel administrativo (sin acceso)
                </span>
            </div>
        </div>

        <!-- Información de contacto -->
        <div class="mt-8 text-center">
            <p class="text-sm text-gray-500 dark:text-zinc-500">
                Si necesitas permisos adicionales o tienes alguna consulta, 
                <br>contacta al administrador del sistema.
            </p>
        </div>
    </main>
</body>
</html>
