<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Colores de Niveles - CMS Zajuna</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 dark:bg-zinc-900 min-h-screen">
    <div class="container mx-auto py-8 px-4">
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-zinc-100 mb-4">
                🎨 Prueba de Colores de Niveles
            </h1>
            <p class="text-gray-600 dark:text-zinc-400 max-w-2xl mx-auto">
                Esta página te permite probar la funcionalidad de personalización de colores en el componente de niveles.
            </p>
        </div>

        <!-- Información de funcionalidades -->
        <div class="mb-8 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-blue-800 dark:text-blue-400 mb-4">
                <i class="fas fa-palette mr-2"></i>
                Funcionalidades de Colores Disponibles
            </h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-blue-700 dark:text-blue-300 mb-2">✅ Colores de Botones</h3>
                    <ul class="text-blue-600 dark:text-blue-400 text-sm space-y-1">
                        <li>• Color de fondo del botón "Ver PDF"</li>
                        <li>• Color del texto del botón "Ver PDF"</li>
                        <li>• Color de fondo del botón "Inscríbete"</li>
                        <li>• Color del texto del botón "Inscríbete"</li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-blue-700 dark:text-blue-300 mb-2">✅ Colores del Nombre del Nivel</h3>
                    <ul class="text-blue-600 dark:text-blue-400 text-sm space-y-1">
                        <li>• Color de fondo cuando no hay imagen</li>
                        <li>• Color del texto del nombre</li>
                        <li>• Vista previa en tiempo real</li>
                        <li>• Aplicación automática</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Instrucciones de prueba -->
        <div class="mb-8 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-yellow-800 dark:text-yellow-400 mb-4">
                <i class="fas fa-info-circle mr-2"></i>
                Instrucciones de Prueba
            </h2>
            <div class="space-y-4">
                <div>
                    <h3 class="font-semibold text-yellow-700 dark:text-yellow-300 mb-2">Para Probar los Colores:</h3>
                    <ol class="text-yellow-600 dark:text-yellow-400 text-sm space-y-2">
                        <li>1. Ve al dashboard del editor</li>
                        <li>2. Crea o edita una página</li>
                        <li>3. Agrega un elemento de "Niveles"</li>
                        <li>4. Agrega al menos un nivel sin imagen</li>
                        <li>5. Ve a la sección "Colores de botones"</li>
                        <li>6. Cambia los colores de los botones</li>
                        <li>7. Ve a la sección "Colores del nombre del nivel"</li>
                        <li>8. Cambia los colores del nombre</li>
                        <li>9. Verifica que se apliquen en la vista previa</li>
                        <li>10. Guarda y verifica en el landing</li>
                    </ol>
                </div>
                
                <div>
                    <h3 class="font-semibold text-yellow-700 dark:text-yellow-300 mb-2">Elementos a Verificar:</h3>
                    <ul class="text-yellow-600 dark:text-yellow-400 text-sm space-y-1">
                        <li>• ✅ Los colores se cambian en tiempo real</li>
                        <li>• ✅ La vista previa muestra los cambios</li>
                        <li>• ✅ Los colores se aplican al guardar</li>
                        <li>• ✅ El nombre del nivel cambia de color cuando no hay imagen</li>
                        <li>• ✅ Los botones mantienen sus colores personalizados</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Ejemplos de combinaciones de colores -->
        <div class="mb-8 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-green-800 dark:text-green-400 mb-4">
                <i class="fas fa-lightbulb mr-2"></i>
                Ejemplos de Combinaciones de Colores
            </h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-zinc-800 rounded-lg p-4 border">
                    <h3 class="font-semibold text-gray-900 dark:text-zinc-100 mb-2">🎓 Académico</h3>
                    <div class="space-y-2 text-sm">
                        <div><strong>PDF:</strong> Azul (#04324d) / Blanco (#ffffff)</div>
                        <div><strong>Inscripción:</strong> Verde (#15803d) / Blanco (#ffffff)</div>
                        <div><strong>Nombre:</strong> Azul (#1e40af) / Blanco (#ffffff)</div>
                    </div>
                </div>
                
                <div class="bg-white dark:bg-zinc-800 rounded-lg p-4 border">
                    <h3 class="font-semibold text-gray-900 dark:text-zinc-100 mb-2">🔥 Energético</h3>
                    <div class="space-y-2 text-sm">
                        <div><strong>PDF:</strong> Naranja (#ea580c) / Blanco (#ffffff)</div>
                        <div><strong>Inscripción:</strong> Rojo (#dc2626) / Blanco (#ffffff)</div>
                        <div><strong>Nombre:</strong> Naranja (#f97316) / Negro (#000000)</div>
                    </div>
                </div>
                
                <div class="bg-white dark:bg-zinc-800 rounded-lg p-4 border">
                    <h3 class="font-semibold text-gray-900 dark:text-zinc-100 mb-2">🌿 Natural</h3>
                    <div class="space-y-2 text-sm">
                        <div><strong>PDF:</strong> Verde (#059669) / Blanco (#ffffff)</div>
                        <div><strong>Inscripción:</strong> Verde claro (#10b981) / Negro (#000000)</div>
                        <div><strong>Nombre:</strong> Verde (#16a34a) / Blanco (#ffffff)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estado del sistema -->
        <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700 p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                <i class="fas fa-server text-indigo-600 mr-2"></i>
                Estado del Sistema de Colores
            </h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div class="text-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                    <p class="text-green-700 dark:text-green-300 font-medium">Colores de Botones</p>
                    <p class="text-green-600 dark:text-green-400 text-sm">Funcionando</p>
                </div>
                <div class="text-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                    <p class="text-green-700 dark:text-green-300 font-medium">Colores de Nombre</p>
                    <p class="text-green-600 dark:text-green-400 text-sm">Funcionando</p>
                </div>
                <div class="text-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                    <p class="text-green-700 dark:text-green-300 font-medium">Vista Previa</p>
                    <p class="text-green-600 dark:text-green-400 text-sm">Tiempo Real</p>
                </div>
            </div>
        </div>

        <!-- Notas importantes -->
        <div class="mt-8 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-purple-800 dark:text-purple-400 mb-4">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Notas Importantes
            </h2>
            <ul class="text-purple-600 dark:text-purple-400 text-sm space-y-2">
                <li>• Los colores del nombre del nivel solo se aplican cuando NO hay imagen</li>
                <li>• Si hay imagen, se muestra la imagen en lugar del nombre con color</li>
                <li>• Los colores se guardan automáticamente al hacer clic en "Actualizar colores"</li>
                <li>• Los cambios se ven en tiempo real en la vista previa</li>
                <li>• Los colores se aplican a todos los niveles del componente</li>
                <li>• Para ver los cambios finales, guarda el elemento y revisa el landing</li>
            </ul>
        </div>
    </div>

    @livewireScripts
</body>
</html>



