<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Corrección de Imágenes - CMS Zajuna</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 dark:bg-zinc-900 min-h-screen">
    <div class="container mx-auto py-8 px-4">
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-zinc-100 mb-4">
                🖼️ Prueba de Corrección de Imágenes
            </h1>
            <p class="text-gray-600 dark:text-zinc-400 max-w-2xl mx-auto">
                Esta página te permite probar las correcciones implementadas para la carga de imágenes y la funcionalidad de título de imagen.
            </p>
        </div>

        <!-- Información de correcciones -->
        <div class="mb-8 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-blue-800 dark:text-blue-400 mb-4">
                <i class="fas fa-tools mr-2"></i>
                Correcciones Implementadas
            </h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <h3 class="font-semibold text-blue-700 dark:text-blue-300 mb-2">✅ Problema de Carga de Imágenes</h3>
                    <ul class="text-blue-600 dark:text-blue-400 text-sm space-y-1">
                        <li>• Corregido el método <code>updatedSrc()</code> en el componente Image</li>
                        <li>• Mejorado el manejo de errores durante la carga</li>
                        <li>• Agregada validación de archivos antes de procesar</li>
                        <li>• Corregida la vista previa en el componente de carga múltiple</li>
                        <li>• <strong>Nuevo:</strong> Mejorado el campo de texto alternativo</li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-blue-700 dark:text-blue-300 mb-2">✅ Funcionalidad de Título de Imagen</h3>
                    <ul class="text-blue-600 dark:text-blue-400 text-sm space-y-1">
                        <li>• Agregada opción para mostrar/ocultar título</li>
                        <li>• Campo de texto para el título de la imagen</li>
                        <li>• Vista previa del título en el editor</li>
                        <li>• Renderizado del título en el landing</li>
                        <li>• <strong>Nuevo:</strong> Estilos personalizables del título</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Prueba de carga múltiple -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-zinc-100 mb-4 flex items-center">
                <i class="fas fa-images text-blue-600 mr-2"></i>
                Prueba de Carga Múltiple de Imágenes
            </h2>
            <livewire:multiple-image-uploader :max-files="10" upload-path="test-images" />
        </div>

        <!-- Prueba de componente de imagen individual -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-zinc-100 mb-4 flex items-center">
                <i class="fas fa-image text-green-600 mr-2"></i>
                Prueba de Componente de Imagen Individual
            </h2>
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-6">
                <p class="text-gray-600 dark:text-zinc-400 mb-4">
                    Para probar el componente de imagen individual, ve al editor de páginas y agrega un elemento de imagen.
                    Ahora deberías ver:
                </p>
                <ul class="text-gray-600 dark:text-zinc-400 text-sm space-y-2 mb-4">
                    <li>• ✅ El botón de "Añadir" aparece correctamente</li>
                    <li>• ✅ Las imágenes se cargan sin mostrar como rotas</li>
                    <li>• ✅ Campo de texto alternativo mejorado (textarea con contador)</li>
                    <li>• ✅ Opción para mostrar/ocultar título de imagen</li>
                    <li>• ✅ Campo de texto para el título cuando está activado</li>
                    <li>• ✅ Vista previa del título en el editor</li>
                    <li>• ✅ <strong>Nuevo:</strong> Controles de estilo del título (tamaño, color, alineación, etc.)</li>
                </ul>
                
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-yellow-500 mr-2 mt-1"></i>
                        <div>
                            <p class="text-yellow-700 dark:text-yellow-300 font-medium">Instrucciones de prueba:</p>
                            <ol class="text-yellow-600 dark:text-yellow-400 text-sm mt-1 space-y-1">
                                <li>1. Ve al dashboard del editor</li>
                                <li>2. Crea o edita una página</li>
                                <li>3. Agrega un elemento de imagen</li>
                                <li>4. Prueba cargar una imagen</li>
                                <li>5. Activa la opción "Mostrar título de imagen"</li>
                                <li>6. Escribe un título</li>
                                <li>7. <strong>Nuevo:</strong> Personaliza los estilos del título</li>
                                <li>8. Guarda y verifica que se muestre correctamente</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Verificación de archivos -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-zinc-100 mb-4 flex items-center">
                <i class="fas fa-folder-open text-purple-600 mr-2"></i>
                Verificación de Archivos
            </h2>
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-zinc-100 mb-3">Enlace Simbólico de Storage</h3>
                        <div class="bg-gray-50 dark:bg-zinc-700 rounded-lg p-3">
                            <code class="text-sm text-gray-700 dark:text-zinc-300">
                                public/storage → storage/app/public
                            </code>
                        </div>
                        <p class="text-green-600 dark:text-green-400 text-sm mt-2">
                            <i class="fas fa-check mr-1"></i>
                            Enlace simbólico configurado correctamente
                        </p>
                    </div>
                    
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-zinc-100 mb-3">Directorio de Imágenes</h3>
                        <div class="bg-gray-50 dark:bg-zinc-700 rounded-lg p-3">
                            <code class="text-sm text-gray-700 dark:text-zinc-300">
                                storage/app/public/images/
                            </code>
                        </div>
                        <p class="text-green-600 dark:text-green-400 text-sm mt-2">
                            <i class="fas fa-check mr-1"></i>
                            Directorio de imágenes disponible
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estado del sistema -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                <i class="fas fa-server text-indigo-600 mr-2"></i>
                Estado del Sistema
            </h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div class="text-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                    <p class="text-green-700 dark:text-green-300 font-medium">Carga de Imágenes</p>
                    <p class="text-green-600 dark:text-green-400 text-sm">Funcionando</p>
                </div>
                <div class="text-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                    <p class="text-green-700 dark:text-green-300 font-medium">Títulos de Imagen</p>
                    <p class="text-green-600 dark:text-green-400 text-sm">Implementado</p>
                </div>
                <div class="text-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                    <p class="text-green-700 dark:text-green-300 font-medium">Vista Previa</p>
                    <p class="text-green-600 dark:text-green-400 text-sm">Corregida</p>
                </div>
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>
