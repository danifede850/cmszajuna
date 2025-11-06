@props([
    'videoUrl' => '',
    'videoTitle' => 'Video',
    'altText' => '',
    'autoplay' => false,
    'class' => 'relative w-full h-0 pb-[56.25%] rounded-lg overflow-hidden shadow-lg'
])

@if(!empty($videoUrl))
    @php
        $cleanVideoUrl = stripslashes($videoUrl);
        $embedUrl = $cleanVideoUrl;
        $isLocalVideo = false;
        
        // Convertir URL de YouTube a embed
        if (strpos($cleanVideoUrl, 'youtube.com/watch') !== false) {
            $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $cleanVideoUrl);
            $videoId = explode('&', $videoId)[0];
            $embedUrl = "https://www.youtube.com/embed/" . $videoId;
        }
        // Convertir URL de Vimeo a embed
        elseif (strpos($cleanVideoUrl, 'vimeo.com') !== false) {
            $videoId = str_replace(['https://vimeo.com/', 'http://vimeo.com/'], '', $cleanVideoUrl);
            $embedUrl = "https://player.vimeo.com/video/" . $videoId;
        }
        // Verificar si es un video local usando el helper
        else {
            $isLocalVideo = \App\Helpers\VideoHelper::isVideo($cleanVideoUrl);
            if ($isLocalVideo) {
                // Si es un video local, extraer la ruta del archivo del storage
                if (strpos($cleanVideoUrl, '/storage/') !== false) {
                    $filePath = str_replace(request()->getSchemeAndHttpHost() . '/storage/', '', $cleanVideoUrl);
                    $embedUrl = Storage::url($filePath);
                } else {
                    $embedUrl = $cleanVideoUrl; // Mantener la URL original si no es del storage
                }
            }
        }
    @endphp
    
    <div {{ $attributes->merge(['class' => $class]) }}>
        @if($isLocalVideo)
            <video 
                class="absolute top-0 left-0 w-full h-full object-cover"
                controls
                preload="metadata"
                @if($autoplay) autoplay muted @endif
                title="{{ $videoTitle }}"
                @if(!empty($altText)) aria-label="{{ e($altText) }}" @endif>
                <source src="{{ $embedUrl }}" type="{{ \App\Helpers\VideoHelper::getMimeType($cleanVideoUrl) }}">
                Tu navegador no soporta el elemento de video.
                @if(!empty($altText))
                    <p>{{ e($altText) }}</p>
                @endif
            </video>
        @else
            <iframe 
                src="{{ $embedUrl }}"
                class="absolute top-0 left-0 w-full h-full"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen
                title="{{ $videoTitle }}"
                @if(!empty($altText)) aria-label="{{ e($altText) }}" @endif>
            </iframe>
        @endif
    </div>
@else
    <div {{ $attributes->merge(['class' => $class]) }}>
        <div class="absolute inset-0 flex items-center justify-center bg-gray-200 dark:bg-zinc-700">
            <div class="text-center">
                <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-zinc-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 002 2v8a2 2 0 002 2z"></path>
                </svg>
                <p class="text-gray-500 dark:text-zinc-400 text-sm">Sin video configurado</p>
            </div>
        </div>
    </div>
@endif 