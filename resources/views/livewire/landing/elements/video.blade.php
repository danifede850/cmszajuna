<x-landing.elements :content="$content">
    @if(!empty($content['videoUrl']))
        <div class="w-full">
            @if(!empty($content['title']))
                <h3 class="text-lg font-medium mb-2">{{ $content['title'] }}</h3>
            @endif
            <video 
                class="w-full rounded-xl shadow-md" 
                @if($content['controls']) controls @endif
                @if($content['autoplay']) autoplay @endif
                @if($content['loop']) loop @endif
                @if($content['muted']) muted @endif
            >
                <source src="{{ $content['videoUrl'] }}" type="video/mp4">
                Tu navegador no soporta la reproducción de videos.
            </video>
        </div>
    @else
        <div class="w-full aspect-video flex items-center justify-center bg-gray-100 rounded-xl">
            <p class="text-gray-500">No hay video disponible</p>
        </div>
    @endif
</x-landing.elements>
