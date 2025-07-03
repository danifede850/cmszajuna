<x-landing.elements :content="$content">
    @if (!empty($content['src']))
        @php
            // Configuración del fondo y título
            $backgroundColor = $content['backgroundColor'] ?? '#000000';
            $showTitle = $content['showTitle'] ?? true;
            $titlePosition = $content['titlePosition'] ?? 'top';
            
            // Configuración del tamaño personalizado
            $style = '';
            if (isset($content['useCustomSize']) && $content['useCustomSize']) {
                $styles = [];
                if (!empty($content['width'])) {
                    $styles[] = 'width: ' . $content['width'] . ($content['widthUnit'] ?? 'px');
                }
                if (!empty($content['height'])) {
                    $styles[] = 'height: ' . $content['height'] . ($content['heightUnit'] ?? 'px');
                }
                $style = implode('; ', $styles);
            }
            
            $videoClasses = (!isset($content['useCustomSize']) || !$content['useCustomSize']) ? 'w-full aspect-video rounded-2xl' : 'rounded-2xl';
        @endphp
        
        <div class="w-full rounded-2xl overflow-hidden" style="background-color: {{ $backgroundColor }};">
            <!-- Título encima del video -->
            @if(!empty($content['title']) && $showTitle && $titlePosition === 'top')
                <div class="px-6 py-4 text-center">
                    <h3 class="text-xl font-bold text-white drop-shadow-lg">{{ $content['title'] }}</h3>
                </div>
            @endif
            
            <div class="relative">
                <video 
                    class="{{ $videoClasses }}" 
                    controls 
                    controlsList="nodownload" 
                    preload="metadata"
                    @if($style) style="{{ $style }}" @endif
                >
                    <source src="{{ $content['src'] }}" type="video/mp4">
                    <source src="{{ $content['src'] }}" type="video/webm">
                    <source src="{{ $content['src'] }}" type="video/ogg">
                    Tu navegador no soporta el elemento de video.
                </video>
            </div>
            
            <!-- Título debajo del video -->
            @if(!empty($content['title']) && $showTitle && $titlePosition === 'bottom')
                <div class="px-6 py-4 text-center">
                    <h3 class="text-xl font-bold text-white drop-shadow-lg">{{ $content['title'] }}</h3>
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