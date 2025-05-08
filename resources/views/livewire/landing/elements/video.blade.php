<x-landing.elements :content="$content">
    @if (count($content['items'] ?? []) > 0)
        <div class="flex flex-col gap-2">
            @foreach ($content['items'] as $item)
                <!-- Video sin márgenes -->
                <div class="w-full rounded-lg" style="background-color: {{ $item['background'] ?? '#f3f4f6' }};">
                    @if(isset($item['title']) && $item['title'])
                        <h3 class="text-lg font-semibold mb-0 pt-1 text-center">{{ $item['title'] }}</h3>
                    @endif
                    <div class="w-full aspect-video">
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
                    </div>
                </div>
                @if(!$loop->last)
                    <div class="my-2 border-b border-gray-100 dark:border-gray-800 w-1/5 mx-auto opacity-50"></div>
                @endif
            @endforeach
        </div>
    @elseif ($content['src'] != '')
        <div class="w-full rounded-lg" style="background-color: {{ $content['background'] ?? '#f3f4f6' }};">
            @if(isset($content['title']) && $content['title'])
                <h3 class="text-lg font-semibold mb-0 pt-1 text-center">{{ $content['title'] }}</h3>
            @endif
            <div class="w-full aspect-video">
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
            </div>
        </div>
    @endif
</x-landing.elements> 