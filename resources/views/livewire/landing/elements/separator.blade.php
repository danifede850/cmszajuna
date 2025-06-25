@php
    $colspan = $content['colspan'] ?? 1;
    $widthClass = match($colspan) {
        1 => 'w-full',
        2 => 'w-1/6',  // 2/12 = 1/6
        3 => 'w-1/4',  // 3/12 = 1/4
        4 => 'w-1/3',  // 4/12 = 1/3
        6 => 'w-1/2',  // 6/12 = 1/2
        8 => 'w-2/3',  // 8/12 = 2/3
        9 => 'w-3/4',  // 9/12 = 3/4
        12 => 'w-full',
        default => 'w-full'
    };
@endphp

<div class="bg-[#04324d] py-[0.7rem] px-[1.7rem] {{ $widthClass }}">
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
