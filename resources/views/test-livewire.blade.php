<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Livewire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8">
        <h1 class="text-2xl font-bold mb-4">Diagnóstico Livewire</h1>
        
        <div class="bg-white p-6 rounded-lg shadow mb-4">
            <h2 class="text-lg font-semibold mb-2">¿Dónde ves el wire:id?</h2>
            <p class="text-gray-600">Este componente debería mostrar contenido normal:</p>
            
            @livewire('settings.users-list')
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-2">Componente de Prueba Simple</h2>
            <div>
                @livewire('toast')
            </div>
        </div>
    </div>
    
    @livewireScripts
</body>
</html>
