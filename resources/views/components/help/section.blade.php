{{--
    Componente de Sección con Ayuda
    
    Crea una sección con título y tooltip de ayuda opcional.
    
    @param string $title - Título de la sección
    @param string $help - Texto de ayuda
    @param string $helpPosition - Posición del tooltip
    @param string $size - Tamaño del título (sm, md, lg)
--}}

@props([
    'title',
    'help' => '',
    'helpPosition' => 'top',
    'size' => 'sm',
    'variant' => 'default'
])

@php
$sectionClasses = match($variant) {
    'highlighted' => 'border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700',
    'simple' => 'mb-4',
    default => 'border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700'
};
@endphp

<div class="{{ $sectionClasses }}">
    <div class="flex items-center gap-2 mb-4">
        <flux:heading :size="$size">{{ $title }}</flux:heading>
        
        @if($help)
            <x-help.tooltip 
                :content="$help" 
                :position="$helpPosition"
                size="xs"
            />
        @endif
    </div>
    
    <div {{ $attributes->merge(['class' => 'space-y-4']) }}>
        {{ $slot }}
    </div>
</div> 