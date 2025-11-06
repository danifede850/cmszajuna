{{--
    Componente de Banner de Tip/Ayuda
    
    Muestra un banner llamativo con tips de ayuda para el usuario.
    
    @param string $title - Título del tip
    @param string $content - Contenido del tip
    @param string $type - Tipo de tip (info, success, warning, tip)
    @param string $icon - Icono personalizado
    @param bool $dismissible - Si se puede cerrar
--}}

@props([
    'title' => '💡 Tip',
    'content' => '',
    'type' => 'info', // info | success | warning | tip
    'icon' => null,
    'dismissible' => true,
    'animation' => 'slide' // slide | fade | bounce
])

@php
$typeClasses = match($type) {
    'success' => [
        'bg' => 'bg-gradient-to-r from-emerald-50 to-green-50 dark:from-emerald-900/20 dark:to-green-900/20',
        'border' => 'border-emerald-200 dark:border-emerald-700',
        'icon' => 'text-emerald-500',
        'title' => 'text-emerald-800 dark:text-emerald-200',
        'content' => 'text-emerald-700 dark:text-emerald-300',
        'defaultIcon' => '✅'
    ],
    'warning' => [
        'bg' => 'bg-gradient-to-r from-amber-50 to-yellow-50 dark:from-amber-900/20 dark:to-yellow-900/20',
        'border' => 'border-amber-200 dark:border-amber-700',
        'icon' => 'text-amber-500',
        'title' => 'text-amber-800 dark:text-amber-200',
        'content' => 'text-amber-700 dark:text-amber-300',
        'defaultIcon' => '⚠️'
    ],
    'tip' => [
        'bg' => 'bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20',
        'border' => 'border-purple-200 dark:border-purple-700',
        'icon' => 'text-purple-500',
        'title' => 'text-purple-800 dark:text-purple-200',
        'content' => 'text-purple-700 dark:text-purple-300',
        'defaultIcon' => '💡'
    ],
    default => [
        'bg' => 'bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20',
        'border' => 'border-blue-200 dark:border-blue-700',
        'icon' => 'text-blue-500',
        'title' => 'text-blue-800 dark:text-blue-200',
        'content' => 'text-blue-700 dark:text-blue-300',
        'defaultIcon' => 'ℹ️'
    ]
};

// El $typeClasses ya contiene las clases correctas del match() anterior
$classes = $typeClasses;

$animationClass = match($animation) {
    'fade' => 'animate-fadeIn',
    'bounce' => 'animate-bounce',
    'slide' => 'animate-slideInDown',
    default => 'animate-slideInDown'
};
@endphp

@if($content)
<div class="{{ $classes['bg'] }} {{ $classes['border'] }} border-l-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-300 {{ $animationClass }}" 
     x-data="{ show: true }" 
     x-show="show" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform scale-95"
     x-transition:enter-end="opacity-100 transform scale-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 transform scale-100"
     x-transition:leave-end="opacity-0 transform scale-95">
    
    <div class="p-4">
        <div class="flex items-start">
            <!-- Icono -->
            <div class="flex-shrink-0">
                <div class="w-8 h-8 rounded-full {{ $classes['bg'] }} flex items-center justify-center {{ $classes['icon'] }} text-lg font-bold shadow-sm">
                    {{ $icon ?? $classes['defaultIcon'] }}
                </div>
            </div>
            
            <!-- Contenido -->
            <div class="ml-3 flex-1">
                <h3 class="text-sm font-semibold {{ $classes['title'] }} mb-1">
                    {{ $title }}
                </h3>
                <div class="text-sm {{ $classes['content'] }} leading-relaxed">
                    {!! $content !!}
                </div>
            </div>
            
            <!-- Botón cerrar -->
            @if($dismissible)
            <div class="ml-4 flex-shrink-0">
                <button @click="show = false" 
                        class="inline-flex rounded-md {{ $classes['content'] }} hover:{{ $classes['title'] }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-transparent transition-colors duration-200">
                    <span class="sr-only">Cerrar</span>
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
            @endif
        </div>
    </div>
</div>
@endif
