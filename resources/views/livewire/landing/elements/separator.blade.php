@php
    $colspan = $content['colspan'] ?? 1;
    // Asegurar que el colspan esté entre 1 y 12
    $colspan = max(1, min(12, $colspan));
    
    // Mapear colspan a clases de Tailwind CSS
    $gridClasses = [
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
    
    $gridClass = $gridClasses[$colspan] ?? 'col-span-1';
@endphp

<div class="{{ $gridClass }}">
    <div class="bg-[#04324d] py-[0.7rem] px-[1.7rem] h-fit">
        <div class="container mx-auto 
                    @if(isset($content['textAlign']) && $content['textAlign'] === 'center') flex justify-center items-center gap-2
                    @elseif(isset($content['textAlign']) && $content['textAlign'] === 'right') flex justify-end items-center gap-2
                    @else flex gap-2 items-center @endif">
            @if((!isset($content['showIcon']) || $content['showIcon']) && !empty($content['selectedZajunaIcon']))
                <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: #39a900;">
                    <i class="{{ $content['selectedZajunaIcon'] }} text-white" style="14px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                </div>
            @elseif((!isset($content['showIcon']) || $content['showIcon']) && !empty($content['separatorIcon']))
                <img src="{{ $content['separatorIcon'] }}" alt="" style="width: 27px; height: 27px;" class="object-contain">
            @elseif((!isset($content['showIcon']) || $content['showIcon']) && empty($content['separatorIcon']) && empty($content['selectedZajunaIcon']))
                <img src="https://zajuna.sena.edu.co/img/icons/pulgar-icon.svg" alt="SENA" style="width: 27px; height: 27px;" class="object-contain">
            @endif
            <h3 class="font-bold text-white">{{ $content['text'] }}</h3>
        </div>
    </div>
</div>


