<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>{{ $title ?? 'Laravel' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Fuente de iconos Zajuna -->
    <link rel="stylesheet" href="{{ asset('zajunaicons/style-fixed.css') }}">
    
    @livewireStyles
</head>

<body>
    <livewire:landing.navbar />
    {{ $slot }}
    
    <!-- Botón de Accesibilidad Nativo (como en gov.co) -->
    <x-accessibility-native />
    
    @livewireScripts
    <livewire:landing.footer />
</body>

</html>