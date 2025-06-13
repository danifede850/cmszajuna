<div class="bg-[#04324d] py-[0.7rem] px-[1.7rem]">
    <div class="container mx-auto 
                @if(isset($content['textAlign']) && $content['textAlign'] === 'center') flex justify-center items-center gap-2
                @elseif(isset($content['textAlign']) && $content['textAlign'] === 'right') flex justify-end items-center gap-2
                @else flex gap-2 items-center @endif">
        @if((!isset($content['showIcon']) || $content['showIcon']) && !empty($content['separatorIcon']))
            <img src="{{ $content['separatorIcon'] }}" alt="" style="width: 27px; height: 27px;" class="object-contain">
        @elseif((!isset($content['showIcon']) || $content['showIcon']) && empty($content['separatorIcon']))
            <img src="https://zajuna.sena.edu.co/img/icons/pulgar-icon.svg" alt="SENA" style="width: 27px; height: 27px;" class="object-contain">
        @endif
        <h3 class="font-bold text-white">{{ $content['text'] }}</h3>
    </div>
</div>
