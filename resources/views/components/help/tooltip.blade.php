{{--
    Componente de Tooltip de Ayuda
    
    Muestra un icono de información con tooltip explicativo.
    
    @param string $content - Texto de ayuda que aparece en el tooltip
    @param string $position - Posición del tooltip (top, bottom, left, right)
    @param string $size - Tamaño del icono (micro, xs, sm, md, lg, xl)
    @param string $variant - Variante del botón (ghost, outline, subtle)
    @param string $type - Tipo de icono (info, question, help)
--}}

@props([
    'content' => '',
    'position' => 'top',
    'size' => 'micro',
    'variant' => 'ghost',
    'type' => 'info'
])

@php
// Mapear tamaños a los soportados por flux:button
$buttonSize = match($size) {
    'micro', 'xs' => 'xs',
    'sm', 'md' => 'sm', 
    'lg', 'xl' => 'base',
    default => 'xs'
};

// Mapear tamaño del icono
$iconSize = match($size) {
    'micro' => 'w-3 h-3',
    'xs' => 'w-3.5 h-3.5',
    'sm' => 'w-4 h-4',
    'md' => 'w-4 h-4',
    'lg' => 'w-5 h-5',
    'xl' => 'w-6 h-6',
    default => 'w-4 h-4'
};

// Seleccionar el SVG según el tipo
$iconPath = match($type) {
    'info' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    'question' => 'M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z',
    'help' => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
    default => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
};

// Clases base del componente
$baseClasses = 'text-zinc-400 hover:text-zinc-600 dark:text-zinc-500 dark:hover:text-zinc-300 transition-colors duration-200';
@endphp

@if($content)
<flux:tooltip content="{{ $content }}" position="{{ $position }}">
    <flux:button 
        :size="$buttonSize" 
        :variant="$variant"
        class="{{ $baseClasses }}"
        type="button"
        {{ $attributes->merge(['aria-label' => 'Mostrar ayuda']) }}
    >
        <svg class="{{ $iconSize }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"></path>
        </svg>
    </flux:button>
</flux:tooltip>
@endif 