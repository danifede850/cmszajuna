{{--
    Componente de Tooltip de Ayuda Estandarizado
    
    Muestra un icono de información (i) con tooltip explicativo.
    Diseño unificado según estándares de UI/UX del proyecto.
    
    @param string $content - Texto de ayuda que aparece en el tooltip
    @param string $position - Posición del tooltip (top, bottom, left, right)
    @param string $size - Tamaño del icono (micro, xs, sm, md, lg, xl)
    
    ESTÁNDAR VISUAL:
    - Icono: "i" en círculo (tipo info) 
    - Color: Azul (#3b82f6 / blue-500)
    - Sin animaciones distractoras
    - Texto con scroll automático si es muy largo
--}}

@props([
    'content' => '',
    'position' => 'top',
    'size' => 'micro',
    'variant' => 'ghost',
    'type' => 'info', // Siempre 'info' para uniformidad
    'color' => 'blue', // Siempre 'blue' para uniformidad (se ignora si se pasa otro valor)
    'highlight' => false,
    'pulse' => false,
    'glow' => false,
    'bounce' => false,
])

@php
// ESTÁNDAR FORZADO: Siempre usar azul e icono "info"
$color = 'blue'; // Ignorar color personalizado
$type = 'info';  // Siempre icono "i" en círculo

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

// Icono estándar: "i" en círculo (info)
$iconPath = 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';

// ============================================
// ESTÁNDAR VISUAL UNIFICADO - SIEMPRE AZUL
// ============================================

// Color estándar del icono: Azul
$colorTextClass = 'text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300';

// Color para efecto pulse (si se usa)
$pulseBgClass = 'bg-blue-400';

// Ring/highlight estándar
$ringClass = 'ring-1 ring-blue-300 dark:ring-blue-600';

// Efecto glow estándar (raramente usado)
$glowClass = 'shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40';

// Construir clases del botón con el estándar azul
$buttonClasses = $colorTextClass;

if ($highlight) {
    $buttonClasses .= ' rounded-full ' . $ringClass;
    if ($glow) {
        $buttonClasses .= ' ' . $glowClass;
    }
    // Efecto hover sutil (sin bounce excesivo)
    $buttonClasses .= ' transform hover:scale-105 transition-transform duration-200';
}
@endphp

@if($content)
<flux:tooltip :content="$content" position="{{ $position }}">
    <div class="relative inline-flex items-center justify-center group">
        @if($pulse)
            <span class="absolute inline-flex h-full w-full rounded-full opacity-15 animate-ping {{ $pulseBgClass }}"></span>
        @endif
        
        <flux:button 
            :size="$buttonSize" 
            :variant="$variant"
            class="{{ $buttonClasses }}"
            type="button"
            {{ $attributes->merge(['aria-label' => 'Mostrar ayuda']) }}
        >
            <svg class="{{ $iconSize }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"></path>
            </svg>
        </flux:button>
    </div>
</flux:tooltip>
@endif 