@props(['content', 'noColspan' => false])
@php
    $columns = $content['columns'] ?? 1;
    $colspan = $content['colspan'] ?? 1;
    
    // Mapear columnas a clases de Tailwind CSS responsive
    $gridColumnClasses = [
        1 => 'grid-cols-1',
        2 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-2', 
        3 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-3',
        4 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-4',
        5 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-5',
        6 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-6',
        7 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-7',
        8 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-8',
        9 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-9',
        10 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-10',
        11 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-11',
        12 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-12'
    ];
    
    $gridColspanClasses = [
        1 => 'col-span-1',
        2 => 'col-span-2', 
        3 => 'col-span-3',
        4 => 'col-span-4',
        5 => 'col-span-5',
        6 => 'col-span-6',
        7 => 'col-span-7',
        8 => 'col-span-8',
        9 => 'col-span-9',
        10 => 'col-span-10',
        11 => 'col-span-11',
        12 => 'col-span-12'
    ];
    
    $gridColumnsClass = $gridColumnClasses[$columns] ?? 'grid-cols-1';
    $gridColspanClass = $gridColspanClasses[$colspan] ?? 'col-span-1';
@endphp
<div class="container gap-2 mx-auto grid {{ $gridColumnsClass }} @if(!$noColspan) {{ $gridColspanClass }} @endif h-fit"
    @if(isset($content['showSectionBg']) && $content['showSectionBg']) 
    style="
        background-color: {{ $content['sectionBgColor'] ?? '#f8f9fa' }}; 
        border-radius: {{ $content['sectionBorderRadius'] ?? '12px' }}; 
        padding: {{ $content['sectionPadding'] ?? '20px' }};"
    @endif>
    {{ $slot }}
</div>