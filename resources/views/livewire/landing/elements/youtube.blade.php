<x-landing.elements :content="$content">
    @if (!empty($content['src']))
        <div class="relative">
            @if(($content['videoType'] ?? 'youtube') === 'youtube')
                <iframe class="w-full aspect-video rounded-2xl" 
                    src="{{ $content['src'] }}" 
                    title="{{ $content['title'] ?? 'YouTube video player' }}" 
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" 
                    allowfullscreen>
                </iframe>
            @else
                <video class="w-full aspect-video rounded-2xl" controls controlsList="nodownload" preload="metadata">
                    <source src="{{ $content['src'] }}" type="video/mp4">
                    <source src="{{ $content['src'] }}" type="video/webm">
                    <source src="{{ $content['src'] }}" type="video/ogg">
                    Tu navegador no soporta el elemento de video.
                </video>
            @endif
            
            @if(!empty($content['title']))
                <div class="absolute bottom-4 left-4 bg-black bg-opacity-70 text-white px-3 py-1 rounded-md">
                    <h3 class="text-sm font-semibold">{{ $content['title'] }}</h3>
                </div>
            @endif
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-gray-100 dark:bg-gray-800 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-600">
            <div class="text-gray-400 dark:text-gray-500 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
            </div>
            <p class="text-gray-500 dark:text-gray-400">Video no configurado</p>
        </div>
    @endif
</x-landing.elements>