@extends('components.layouts.app')

@section('title', 'Prueba de Almacenamiento Local')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-zinc-900 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Encabezado -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm p-6 mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-zinc-100 mb-2">
                <i class="fas fa-lock mr-2 text-orange-500"></i>
                Prueba de Almacenamiento Local
            </h1>
            <p class="text-gray-600 dark:text-zinc-400">
                Demostración de cómo funcionan los archivos en almacenamiento local (privado)
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <!-- Panel de explicación -->
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                    <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                    ¿Cómo funciona el almacenamiento local?
                </h2>
                
                <div class="space-y-4">
                    <div class="p-4 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-lg">
                        <h3 class="font-medium text-orange-800 dark:text-orange-200 mb-2">
                            📂 Ubicación física
                        </h3>
                        <p class="text-sm text-orange-700 dark:text-orange-300">
                            Los archivos se guardan en <code class="bg-orange-100 dark:bg-orange-900/40 px-1 rounded">storage/app/private/</code> 
                            en tu servidor y no son accesibles públicamente.
                        </p>
                    </div>
                    
                    <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                        <h3 class="font-medium text-red-800 dark:text-red-200 mb-2">
                            🚫 Sin acceso directo
                        </h3>
                        <p class="text-sm text-red-700 dark:text-red-300">
                            No tienen URL pública. No puedes escribir 
                            <code class="bg-red-100 dark:bg-red-900/40 px-1 rounded">tudominio.com/archivo.jpg</code> 
                            en el navegador.
                        </p>
                    </div>
                    
                    <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                        <h3 class="font-medium text-green-800 dark:text-green-200 mb-2">
                            🔐 Acceso controlado
                        </h3>
                        <p class="text-sm text-green-700 dark:text-green-300">
                            Solo se pueden acceder a través de rutas especiales de tu aplicación que verifican permisos.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Panel de demostración -->
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                    <i class="fas fa-play-circle mr-2 text-green-500"></i>
                    Demostración práctica
                </h2>
                
                <div class="space-y-4">
                    <!-- Paso 1 -->
                    <div class="border border-gray-200 dark:border-zinc-700 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <span class="flex items-center justify-center w-6 h-6 bg-blue-500 text-white text-sm font-medium rounded-full mr-3">1</span>
                            <h3 class="font-medium text-gray-900 dark:text-zinc-100">Ve al Gestor de Archivos</h3>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-zinc-400 ml-9">
                            <a href="{{ route('dashboard.file-manager') }}" 
                               class="text-blue-600 dark:text-blue-400 hover:underline">
                                Ir al Gestor de Archivos →
                            </a>
                        </p>
                    </div>
                    
                    <!-- Paso 2 -->
                    <div class="border border-gray-200 dark:border-zinc-700 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <span class="flex items-center justify-center w-6 h-6 bg-blue-500 text-white text-sm font-medium rounded-full mr-3">2</span>
                            <h3 class="font-medium text-gray-900 dark:text-zinc-100">Cambia a "Local"</h3>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-zinc-400 ml-9">
                            En el selector de almacenamiento, elige "🔒 Local (Privado)"
                        </p>
                    </div>
                    
                    <!-- Paso 3 -->
                    <div class="border border-gray-200 dark:border-zinc-700 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <span class="flex items-center justify-center w-6 h-6 bg-blue-500 text-white text-sm font-medium rounded-full mr-3">3</span>
                            <h3 class="font-medium text-gray-900 dark:text-zinc-100">Sube un archivo</h3>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-zinc-400 ml-9">
                            Usa el botón "Subir" para agregar cualquier archivo (imagen, documento, etc.)
                        </p>
                    </div>
                    
                    <!-- Paso 4 -->
                    <div class="border border-gray-200 dark:border-zinc-700 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <span class="flex items-center justify-center w-6 h-6 bg-blue-500 text-white text-sm font-medium rounded-full mr-3">4</span>
                            <h3 class="font-medium text-gray-900 dark:text-zinc-100">Observa las diferencias</h3>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-zinc-400 ml-9">
                            Verás que aparecen botones de "Descargar" y "Ver" en lugar de vista previa automática
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comparación de tipos de almacenamiento -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm p-6 mt-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                <i class="fas fa-balance-scale mr-2 text-purple-500"></i>
                Comparación: Público vs Local
            </h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Almacenamiento Público -->
                <div class="border border-green-200 dark:border-green-800 rounded-lg p-4">
                    <h3 class="font-medium text-green-800 dark:text-green-200 mb-3 flex items-center">
                        <i class="fas fa-globe mr-2"></i>
                        Almacenamiento Público
                    </h3>
                    
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center text-green-700 dark:text-green-300">
                            <i class="fas fa-check w-4 mr-2"></i>
                            <span>URL pública directa</span>
                        </div>
                        <div class="flex items-center text-green-700 dark:text-green-300">
                            <i class="fas fa-check w-4 mr-2"></i>
                            <span>Vista previa automática</span>
                        </div>
                        <div class="flex items-center text-green-700 dark:text-green-300">
                            <i class="fas fa-check w-4 mr-2"></i>
                            <span>Reproducción de videos</span>
                        </div>
                        <div class="flex items-center text-green-700 dark:text-green-300">
                            <i class="fas fa-check w-4 mr-2"></i>
                            <span>Acceso desde cualquier lugar</span>
                        </div>
                        <div class="flex items-center text-red-600 dark:text-red-400">
                            <i class="fas fa-times w-4 mr-2"></i>
                            <span>Sin control de acceso</span>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-3 bg-green-50 dark:bg-green-900/20 rounded">
                        <p class="text-xs text-green-700 dark:text-green-300">
                            <strong>Ideal para:</strong> Imágenes del sitio web, videos promocionales, contenido que quieres que sea accesible.
                        </p>
                    </div>
                </div>
                
                <!-- Almacenamiento Local -->
                <div class="border border-orange-200 dark:border-orange-800 rounded-lg p-4">
                    <h3 class="font-medium text-orange-800 dark:text-orange-200 mb-3 flex items-center">
                        <i class="fas fa-lock mr-2"></i>
                        Almacenamiento Local
                    </h3>
                    
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center text-orange-700 dark:text-orange-300">
                            <i class="fas fa-check w-4 mr-2"></i>
                            <span>Máxima seguridad</span>
                        </div>
                        <div class="flex items-center text-orange-700 dark:text-orange-300">
                            <i class="fas fa-check w-4 mr-2"></i>
                            <span>Control total de acceso</span>
                        </div>
                        <div class="flex items-center text-orange-700 dark:text-orange-300">
                            <i class="fas fa-check w-4 mr-2"></i>
                            <span>Archivos privados</span>
                        </div>
                        <div class="flex items-center text-orange-700 dark:text-orange-300">
                            <i class="fas fa-check w-4 mr-2"></i>
                            <span>Descarga controlada</span>
                        </div>
                        <div class="flex items-center text-red-600 dark:text-red-400">
                            <i class="fas fa-times w-4 mr-2"></i>
                            <span>Sin URL pública</span>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-3 bg-orange-50 dark:bg-orange-900/20 rounded">
                        <p class="text-xs text-orange-700 dark:text-orange-300">
                            <strong>Ideal para:</strong> Documentos confidenciales, archivos de usuarios, backups, contenido que requiere autenticación.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ejemplos de rutas -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm p-6 mt-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                <i class="fas fa-code mr-2 text-indigo-500"></i>
                Rutas disponibles para archivos locales
            </h2>
            
            <div class="grid gap-4">
                <div class="p-4 bg-gray-50 dark:bg-zinc-700 rounded-lg">
                    <h3 class="font-medium text-gray-900 dark:text-zinc-100 mb-2">Descargar archivo</h3>
                    <code class="text-sm text-blue-600 dark:text-blue-400 break-all">
                        {{ url('/local-files/download/nombre-del-archivo.pdf') }}
                    </code>
                    <p class="text-xs text-gray-600 dark:text-zinc-400 mt-1">
                        Fuerza la descarga del archivo al dispositivo del usuario
                    </p>
                </div>
                
                <div class="p-4 bg-gray-50 dark:bg-zinc-700 rounded-lg">
                    <h3 class="font-medium text-gray-900 dark:text-zinc-100 mb-2">Ver archivo (si es posible)</h3>
                    <code class="text-sm text-blue-600 dark:text-blue-400 break-all">
                        {{ url('/local-files/serve/imagen.jpg') }}
                    </code>
                    <p class="text-xs text-gray-600 dark:text-zinc-400 mt-1">
                        Muestra el archivo en el navegador (para imágenes, PDFs, etc.)
                    </p>
                </div>
                
                <div class="p-4 bg-gray-50 dark:bg-zinc-700 rounded-lg">
                    <h3 class="font-medium text-gray-900 dark:text-zinc-100 mb-2">Información del archivo (API)</h3>
                    <code class="text-sm text-blue-600 dark:text-blue-400 break-all">
                        {{ url('/local-files/info/documento.docx') }}
                    </code>
                    <p class="text-xs text-gray-600 dark:text-zinc-400 mt-1">
                        Devuelve información detallada del archivo en formato JSON
                    </p>
                </div>
            </div>
            
            <div class="mt-4 p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded">
                <p class="text-sm text-amber-800 dark:text-amber-200">
                    <i class="fas fa-shield-alt mr-1"></i>
                    <strong>Importante:</strong> Todas estas rutas requieren que el usuario esté autenticado. Si no has iniciado sesión, obtendrás un error 403 (Acceso denegado).
                </p>
            </div>
        </div>

        <!-- Casos de uso prácticos -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm p-6 mt-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                Casos de uso prácticos
            </h2>
            
            <div class="grid md:grid-cols-3 gap-4">
                <div class="p-4 border border-gray-200 dark:border-zinc-700 rounded-lg">
                    <h3 class="font-medium text-gray-900 dark:text-zinc-100 mb-2">
                        📄 Documentos confidenciales
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-zinc-400">
                        Contratos, reportes internos, datos sensibles que solo ciertos usuarios pueden ver.
                    </p>
                </div>
                
                <div class="p-4 border border-gray-200 dark:border-zinc-700 rounded-lg">
                    <h3 class="font-medium text-gray-900 dark:text-zinc-100 mb-2">
                        👤 Archivos de usuarios
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-zinc-400">
                        Documentos subidos por usuarios que solo ellos mismos o administradores pueden acceder.
                    </p>
                </div>
                
                <div class="p-4 border border-gray-200 dark:border-zinc-700 rounded-lg">
                    <h3 class="font-medium text-gray-900 dark:text-zinc-100 mb-2">
                        💾 Backups y logs
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-zinc-400">
                        Archivos de respaldo, logs del sistema, datos temporales que no deben ser públicos.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 