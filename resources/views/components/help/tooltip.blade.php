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
    'type' => 'info',
    'color' => 'blue', // blue | emerald | amber | purple | pink
    'highlight' => false,  // Más sutil
    'pulse' => false,      // Sin pulse por defecto
    'glow' => false,       // Sin glow por defecto
    'bounce' => false,     // Sin bounce
])

@php
// Mapear tamaños a los soportados por flux:button
$buttonSize = match($size) {
    'micro', 'xs' => 'xs',
    'sm', 'md' => 'sm', 
    'lg', 'xl' => 'base',
    default => 'xs'
};

// Mapear tamaño del icono (tamaños normales)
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

// Clases base del componente (más sutil)
$baseClasses = 'text-zinc-400 hover:text-zinc-600 dark:text-zinc-500 dark:hover:text-zinc-300 transition-colors duration-200';

// Clases de color para énfasis (colores más sutiles)
$colorTextClass = match($color) {
    'emerald' => 'text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300',
    'amber' => 'text-amber-600 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-300',
    'purple' => 'text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300',
    'pink' => 'text-pink-600 hover:text-pink-700 dark:text-pink-400 dark:hover:text-pink-300',
    default => 'text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300',
};

// Clases para el efecto pulse (más vibrante)
$pulseBgClass = match($color) {
    'emerald' => 'bg-emerald-400',
    'amber' => 'bg-amber-400', 
    'purple' => 'bg-purple-400',
    'pink' => 'bg-pink-400',
    default => 'bg-blue-400',
};

// Clases para el ring/highlight (más sutil)
$ringClass = match($color) {
    'emerald' => 'ring-1 ring-emerald-300 dark:ring-emerald-600',
    'amber' => 'ring-1 ring-amber-300 dark:ring-amber-600',
    'purple' => 'ring-1 ring-purple-300 dark:ring-purple-600',
    'pink' => 'ring-1 ring-pink-300 dark:ring-pink-600',
    default => 'ring-1 ring-blue-300 dark:ring-blue-600',
};

// Clases para el efecto glow
$glowClass = match($color) {
    'emerald' => 'shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/40',
    'amber' => 'shadow-lg shadow-amber-500/25 hover:shadow-amber-500/40',
    'purple' => 'shadow-lg shadow-purple-500/25 hover:shadow-purple-500/40',
    'pink' => 'shadow-lg shadow-pink-500/25 hover:shadow-pink-500/40',
    default => 'shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40',
};

// Clases para background gradient
$bgGradientClass = match($color) {
    'emerald' => 'bg-gradient-to-br from-emerald-50 to-emerald-100 hover:from-emerald-100 hover:to-emerald-200 dark:from-emerald-900/20 dark:to-emerald-800/20',
    'amber' => 'bg-gradient-to-br from-amber-50 to-amber-100 hover:from-amber-100 hover:to-amber-200 dark:from-amber-900/20 dark:to-amber-800/20',
    'purple' => 'bg-gradient-to-br from-purple-50 to-purple-100 hover:from-purple-100 hover:to-purple-200 dark:from-purple-900/20 dark:to-purple-800/20',
    'pink' => 'bg-gradient-to-br from-pink-50 to-pink-100 hover:from-pink-100 hover:to-pink-200 dark:from-pink-900/20 dark:to-pink-800/20',
    default => 'bg-gradient-to-br from-blue-50 to-blue-100 hover:from-blue-100 hover:to-blue-200 dark:from-blue-900/20 dark:to-blue-800/20',
};

// Construir clases del botón (más sutil)
$buttonClasses = $baseClasses;
if ($highlight) {
    $buttonClasses = $colorTextClass . ' rounded-full ' . $ringClass;
    if ($glow) {
        $buttonClasses .= ' ' . $glowClass;
    }
    if ($bounce) {
        $buttonClasses .= ' hover:animate-bounce';
    }
    // Efecto hover sutil
    $buttonClasses .= ' transform hover:scale-105 transition-transform duration-200';
} else {
    // Sin highlight, usar solo color
    $buttonClasses = $colorTextClass;
}
@endphp

@if($content)
<flux:tooltip content="{{ $content }}" position="{{ $position }}">
    <div class="relative inline-flex items-center justify-center group">
        @if($pulse)
            <!-- Efecto pulse sutil -->
            <span class="absolute inline-flex h-full w-full rounded-full opacity-15 animate-ping {{ $pulseBgClass }}"></span>
        @endif
        
        <flux:button 
            :size="$buttonSize" 
            :variant="$variant"
            class="{{ $buttonClasses }}"
            type="button"
            {{ $attributes->merge(['aria-label' => 'Mostrar ayuda']) }}
        >
            <!-- Icono sin rotación excesiva -->
            <svg class="{{ $iconSize }}" 
                 fill="none" 
                 stroke="currentColor" 
                 viewBox="0 0 24 24" 
                 xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" 
                      stroke-linejoin="round" 
                      stroke-width="2" 
                      d="{{ $iconPath }}"></path>
            </svg>
        </flux:button>
    </div>
</flux:tooltip>
@endif 