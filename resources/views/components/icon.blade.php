@props([
    'name' => '',
    'size' => '24',
    'class' => '',
    'fill' => 'currentColor',
    'stroke' => 'none',
    'type' => 'svg' // 'svg' para archivos SVG, 'font' para fuentes de iconos, 'inline' para SVG inline
])

@php
    $iconClass = "w-{$size} h-{$size} {$class}";
    $sizeAttr = is_numeric($size) ? $size : '24';
@endphp

@if($type === 'svg' && $name)
    {{-- Usar archivo SVG desde la carpeta de iconos --}}
    <img src="{{ asset('zajunaicons/' . $name . '.svg') }}" 
         alt="{{ $name }}" 
         width="{{ $sizeAttr }}" 
         height="{{ $sizeAttr }}"
         class="{{ $iconClass }}"
         style="fill: {{ $fill }};">

@elseif($type === 'font' && $name)
    {{-- Usar fuente de iconos Zajuna --}}
    <i class="zicon-{{ $name }} {{ $iconClass }}" 
       style="font-size: {{ $sizeAttr }}px; color: {{ $fill }};"></i>

@elseif($type === 'inline')
    {{-- SVG inline personalizado --}}
    {{ $slot }}

@else
    {{-- Iconos predefinidos inline --}}
    @switch($name)
        @case('accessibility')
            <svg width="{{ $sizeAttr }}" height="{{ $sizeAttr }}" viewBox="0 0 24 24" fill="{{ $fill }}" class="{{ $iconClass }}">
                <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2Z"/>
                <path d="M21 9V7L15 5.5C14.8 5.4 14.6 5.4 14.4 5.5L12 6.5L9.6 5.5C9.4 5.4 9.2 5.4 9 5.5L3 7V9L9 7.5L12 8.5L15 7.5L21 9Z"/>
                <path d="M16 12V14C16 15.1 15.1 16 14 16H10C8.9 16 8 15.1 8 14V12H16Z"/>
                <path d="M8 16L6 22H8L9 19H15L16 22H18L16 16H8Z"/>
            </svg>
            @break

        @case('zoom-in')
            <svg width="{{ $sizeAttr }}" height="{{ $sizeAttr }}" viewBox="0 0 24 24" fill="{{ $fill }}" class="{{ $iconClass }}">
                <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5C16 5.91 13.09 3 9.5 3S3 5.91 3 9.5S5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5S14 7.01 14 9.5S11.99 14 9.5 14z"/>
                <path d="M12 10h-2v2H9v-2H7V9h2V7h1v2h2v1z"/>
            </svg>
            @break

        @case('zoom-out')
            <svg width="{{ $sizeAttr }}" height="{{ $sizeAttr }}" viewBox="0 0 24 24" fill="{{ $fill }}" class="{{ $iconClass }}">
                <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5C16 5.91 13.09 3 9.5 3S3 5.91 3 9.5S5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5S14 7.01 14 9.5S11.99 14 9.5 14z"/>
                <path d="M7 9h5v1H7z"/>
            </svg>
            @break

        @case('contrast')
            <svg width="{{ $sizeAttr }}" height="{{ $sizeAttr }}" viewBox="0 0 24 24" fill="{{ $fill }}" class="{{ $iconClass }}">
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5S21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12S9.24 7 12 7S17 9.24 17 12S14.76 17 12 17Z"/>
                <path d="M12 9C10.34 9 9 10.34 9 12S10.34 15 12 15S15 13.66 15 12S13.66 9 12 9Z"/>
            </svg>
            @break

        @case('dyslexia')
            <svg width="{{ $sizeAttr }}" height="{{ $sizeAttr }}" viewBox="0 0 24 24" fill="{{ $fill }}" class="{{ $iconClass }}">
                <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.89 22 5.99 22H18C19.1 22 20 21.1 20 20V8L14 2ZM18 20H6V4H13V9H18V20Z"/>
                <path d="M8 12H16V13H8V12Z"/>
                <path d="M8 14H13V15H8V14Z"/>
                <path d="M8 16H15V17H8V16Z"/>
                <circle cx="6" cy="8" r="1"/>
                <circle cx="8" cy="10" r="0.5"/>
                <circle cx="10" cy="8.5" r="0.5"/>
            </svg>
            @break

        @case('reader')
            <svg width="{{ $sizeAttr }}" height="{{ $sizeAttr }}" viewBox="0 0 24 24" fill="{{ $fill }}" class="{{ $iconClass }}">
                <path d="M9 5C7.89 5 7 5.89 7 7V17C7 18.11 7.89 19 9 19H15C16.11 19 17 18.11 17 17V7C17 5.89 16.11 5 15 5H9ZM9 7H15V17H9V7Z"/>
                <path d="M11 8.5H13V9.5H11V8.5Z"/>
                <path d="M11 10.5H13V11.5H11V10.5Z"/>
                <path d="M11 12.5H13V13.5H11V12.5Z"/>
                <circle cx="4" cy="12" r="1.5"/>
                <circle cx="20" cy="12" r="1.5"/>
            </svg>
            @break

        @case('restore')
            <svg width="{{ $sizeAttr }}" height="{{ $sizeAttr }}" viewBox="0 0 24 24" fill="{{ $fill }}" class="{{ $iconClass }}">
                <path d="M12 5V1L7 6L12 11V7C15.31 7 18 9.69 18 13S15.31 19 12 19S6 16.31 6 13H4C4 17.42 7.58 21 12 21S20 17.42 20 13S16.42 5 12 5Z"/>
            </svg>
            @break

        @default
            {{-- Icono por defecto --}}
            <svg width="{{ $sizeAttr }}" height="{{ $sizeAttr }}" viewBox="0 0 24 24" fill="{{ $fill }}" class="{{ $iconClass }}">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
    @endswitch
@endif 