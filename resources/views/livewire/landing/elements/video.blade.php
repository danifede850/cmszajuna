<x-landing.elements :content="$content">
    @if (count($content['items'] ?? []) > 0)
        <div class="flex flex-col gap-2">
            @foreach ($content['items'] as $item)
                <!-- Video sin márgenes -->
                <div class="w-full rounded-lg relative" style="background-color: {{ $item['background'] ?? '#f3f4f6' }};">
                    <div class="w-full aspect-video relative">
                        @php
                            $videoUrl = $item['src'] ?? '';
                            // Eliminar @ si existe al principio de la URL
                            if (substr($videoUrl, 0, 1) === '@') {
                                $videoUrl = substr($videoUrl, 1);
                            }
                            // Detectar si es una URL de YouTube
                            $isYouTube = preg_match('/youtube\.com\/watch\?v=([^&]+)/', $videoUrl, $matches) || 
                                        preg_match('/youtu\.be\/([^?]+)/', $videoUrl, $matches);
                            $youtubeId = $isYouTube ? ($matches[1] ?? '') : '';
                        @endphp

                        @if($isYouTube && !empty($youtubeId))
                            <iframe class="w-full h-full rounded-lg" 
                                src="https://www.youtube.com/embed/{{ $youtubeId }}" 
                                title="YouTube video player" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        @else
                            <video class="w-full h-full rounded-lg" controls controlsList="nodownload" preload="metadata">
                                <source src="{{ $videoUrl }}" type="video/mp4">
                                <source src="{{ $videoUrl }}" type="video/webm">
                                <source src="{{ $videoUrl }}" type="video/ogg">
                                Tu navegador no soporta el elemento de video.
                            </video>
                        @endif
                        
                        @if(isset($item['title']) && $item['title'])
                            <div class="absolute top-2 left-2 bg-black bg-opacity-70 text-white px-3 py-1 rounded-md">
                                <h3 class="text-sm font-semibold">{{ $item['title'] }}</h3>
                            </div>
                        @endif
                    </div>
                </div>
                @if(!$loop->last)
                    <div class="my-2 border-b border-gray-100 dark:border-gray-800 w-1/5 mx-auto opacity-50"></div>
                @endif
            @endforeach
        </div>
    @elseif ($content['src'] != '')
        <div class="w-full rounded-lg relative" style="background-color: {{ $content['background'] ?? '#f3f4f6' }};">
            <div class="w-full aspect-video relative">
                @php
                    $videoUrl = $content['src'] ?? '';
                    // Eliminar @ si existe al principio de la URL
                    if (substr($videoUrl, 0, 1) === '@') {
                        $videoUrl = substr($videoUrl, 1);
                    }
                    // Detectar si es una URL de YouTube
                    $isYouTube = preg_match('/youtube\.com\/watch\?v=([^&]+)/', $videoUrl, $matches) || 
                                preg_match('/youtu\.be\/([^?]+)/', $videoUrl, $matches);
                    $youtubeId = $isYouTube ? ($matches[1] ?? '') : '';
                @endphp

                @if($isYouTube && !empty($youtubeId))
                    <iframe class="w-full h-full rounded-lg" 
                        src="https://www.youtube.com/embed/{{ $youtubeId }}" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                @else
                    <video class="w-full h-full rounded-lg" controls controlsList="nodownload" preload="metadata">
                        <source src="{{ $videoUrl }}" type="video/mp4">
                        <source src="{{ $videoUrl }}" type="video/webm">
                        <source src="{{ $videoUrl }}" type="video/ogg">
                        Tu navegador no soporta el elemento de video.
                    </video>
                @endif
                
                @if(isset($content['title']) && $content['title'])
                    <div class="absolute top-2 left-2 bg-black bg-opacity-70 text-white px-3 py-1 rounded-md">
                        <h3 class="text-sm font-semibold">{{ $content['title'] }}</h3>
                    </div>
                @endif
            </div>
        </div>
    @endif
</x-landing.elements> 