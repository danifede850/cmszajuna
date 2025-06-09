<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Carga Múltiple de Imágenes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 dark:bg-zinc-900 min-h-screen">
    <div class="container mx-auto py-8 px-4">
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-zinc-100 mb-4">
                🚀 Prueba de Carga Múltiple de Imágenes
            </h1>
            <p class="text-gray-600 dark:text-zinc-400 max-w-2xl mx-auto">
                Esta página te permite probar la nueva funcionalidad de carga múltiple de imágenes. 
                Puedes subir hasta 20 imágenes de una vez, incluyendo el formato <strong>WebP</strong> para mejor compresión.
            </p>
        </div>

        <!-- Componente de carga múltiple especializado -->
        <div class="mb-12">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-zinc-100 mb-4 flex items-center">
                <i class="fas fa-images text-blue-600 mr-2"></i>
                Componente Especializado para Imágenes
            </h2>
            <livewire:multiple-image-uploader :max-files="20" upload-path="test-images" />
        </div>

        <!-- FileManager con función múltiple -->
        <div class="mb-12">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-zinc-100 mb-4 flex items-center">
                <i class="fas fa-folder-open text-green-600 mr-2"></i>
                FileManager Completo
            </h2>
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700" style="height: 600px;">
                <livewire:file-manager.file-manager path="" file-manager-mode="normal" />
            </div>
        </div>

        <!-- Información adicional -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                    Características del Componente Especializado
                </h3>
                <ul class="space-y-2 text-gray-600 dark:text-zinc-400 text-sm">
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Diseñado específicamente para imágenes</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Soporte completo para WebP</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Drag & Drop intuitivo</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Vista previa de archivos</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Validación en tiempo real</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Progreso de subida visible</span>
                    </li>
                </ul>
            </div>

            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4 flex items-center">
                    <i class="fas fa-cog text-purple-600 mr-2"></i>
                    Características del FileManager
                </h3>
                <ul class="space-y-2 text-gray-600 dark:text-zinc-400 text-sm">
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Gestor completo de archivos</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Modo único y múltiple</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Todos los tipos de archivo</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Navegación de directorios</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Vista previa multimedia</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                        <span>Operaciones avanzadas</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Guía rápida -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-900/20 dark:to-purple-900/20 rounded-lg p-6 border border-blue-200 dark:border-blue-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4 flex items-center">
                <i class="fas fa-rocket text-purple-600 mr-2"></i>
                Guía Rápida de Uso
            </h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium text-gray-900 dark:text-zinc-100 mb-2">Para imágenes WebP:</h4>
                    <ol class="list-decimal list-inside space-y-1 text-sm text-gray-600 dark:text-zinc-400">
                        <li>Convierte tus imágenes a WebP (recomendado)</li>
                        <li>Arrastra los archivos al área de subida</li>
                        <li>Revisa la vista previa</li>
                        <li>Haz clic en "Subir imágenes"</li>
                    </ol>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900 dark:text-zinc-100 mb-2">Formatos soportados:</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 rounded text-xs font-medium">WebP</span>
                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 rounded text-xs font-medium">JPG</span>
                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 rounded text-xs font-medium">PNG</span>
                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 rounded text-xs font-medium">GIF</span>
                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 rounded text-xs font-medium">SVG</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewireScripts
    
    <script>
        // Listener global para eventos de carga
        document.addEventListener('livewire:load', function () {
            Livewire.on('images-uploaded', (data) => {
                alert(`¡Éxito! Se subieron ${data.count} imagen(es) correctamente.`);
            });
            
            Livewire.on('files-uploaded', (data) => {
                alert(`¡Éxito! ${data.message}`);
            });
        });
    </script>
</body>
</html> 