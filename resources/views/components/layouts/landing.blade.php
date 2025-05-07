<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>{{ $title ?? 'Laravel' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body>
    <livewire:landing.navbar />
    {{ $slot }}
    
    @auth
    <!-- Botón flotante para volver al editor (visible solo para usuarios autenticados) -->
    <a href="{{ route('dashboard.editor') }}" 
       class="fixed bottom-4 right-4 z-50 bg-[#04324d] hover:bg-[#032236] text-white p-3 rounded-full shadow-lg transition-all transform hover:scale-105 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
        <span class="hidden md:inline">Volver al Editor</span>
    </a>
    @endauth
    
    @livewireScripts
    <livewire:landing.footer />
</body>

</html>