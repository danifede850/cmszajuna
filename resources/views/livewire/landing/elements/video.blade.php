<x-landing.elements :content="$content">
    @php
        // Compatibilidad: verificar si existe el nuevo formato de múltiples videos
        $videos = [];
        
        if (isset($content['videos']) && is_array($content['videos'])) {
            // Nuevo formato con múltiples videos
            $videos = $content['videos'];
        } elseif (!empty($content['src'])) {
            // Formato anterior con un solo video - convertir al nuevo formato
            $videos = [
                [
                    'src' => $content['src'],
                    'title' => $content['title'] ?? '',
                    'backgroundColor' => $content['backgroundColor'] ?? '#000000',
                    'showTitle' => $content['showTitle'] ?? true,
                    'titlePosition' => $content['titlePosition'] ?? 'top',
                    'useCustomSize' => $content['useCustomSize'] ?? false,
                    'width' => $content['width'] ?? '',
                    'widthUnit' => $content['widthUnit'] ?? 'px',
                    'height' => $content['height'] ?? '',
                    'heightUnit' => $content['heightUnit'] ?? 'px',
                    'autoplay' => $content['autoplay'] ?? false,
                ]
            ];
        }
    @endphp

    @if(count($videos) > 0)
        <!-- Contenedor para múltiples videos -->
        <div class="space-y-6">
            @foreach($videos as $index => $video)
                @if(!empty($video['src']))
                    @php
                        // Configuración del fondo y título para cada video
                        $backgroundColor = $video['backgroundColor'] ?? '#000000';
                        $showTitle = $video['showTitle'] ?? true;
                        $titlePosition = $video['titlePosition'] ?? 'top';
                        
                        // Configuración del tamaño personalizado para cada video
                        $style = '';
                        if (isset($video['useCustomSize']) && $video['useCustomSize']) {
                            $styles = [];
                            if (!empty($video['width'])) {
                                $styles[] = 'width: ' . $video['width'] . ($video['widthUnit'] ?? 'px');
                            }
                            if (!empty($video['height'])) {
                                $styles[] = 'height: ' . $video['height'] . ($video['heightUnit'] ?? 'px');
                            }
                            $style = implode('; ', $styles);
                        }
                        
                        $videoClasses = (!isset($video['useCustomSize']) || !$video['useCustomSize']) ? 'w-full aspect-video rounded-2xl' : 'rounded-2xl';
                    @endphp
                    
                    <div class="w-full rounded-2xl overflow-hidden shadow-lg" style="background-color: {{ $backgroundColor }};">
                        <!-- Título encima del video -->
                        @if(!empty($video['title']) && $showTitle && $titlePosition === 'top')
                            <div class="px-6 py-4 text-center">
                                <h3 class="text-xl font-bold text-white drop-shadow-lg">{{ $video['title'] }}</h3>
                            </div>
                        @endif
                        
                        <div class="relative">
                            <video 
                                class="{{ $videoClasses }}" 
                                controls 
                                controlsList="nodownload" 
                                preload="metadata"
                                @if(isset($video['autoplay']) && $video['autoplay']) autoplay muted @endif
                                @if($style) style="{{ $style }}" @endif
                                @if(!empty($video['altText'])) aria-label="{{ e($video['altText']) }}" @endif
                                @if(!empty($video['title'])) title="{{ e($video['title']) }}" @endif
                            >
                                <source src="{{ $video['src'] }}" type="video/mp4">
                                <source src="{{ $video['src'] }}" type="video/webm">
                                <source src="{{ $video['src'] }}" type="video/ogg">
                                Tu navegador no soporta el elemento de video.
                                @if(!empty($video['altText']))
                                    <p>{{ e($video['altText']) }}</p>
                                @endif
                            </video>
                        </div>
                        
                        <!-- Título debajo del video -->
                        @if(!empty($video['title']) && $showTitle && $titlePosition === 'bottom')
                            <div class="px-6 py-4 text-center">
                                <h3 class="text-xl font-bold text-white drop-shadow-lg">{{ $video['title'] }}</h3>
                            </div>
                        @endif
                        
                        <!-- Indicador de video múltiple -->
                        @if(count($videos) > 1)
                            <div class="px-6 py-2 text-center border-t border-white/20">
                                <p class="text-white/75 text-sm">Video {{ $index + 1 }} de {{ count($videos) }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <!-- Placeholder cuando no hay videos -->
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-gray-100 dark:bg-gray-800 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-600">
            <div class="text-gray-400 dark:text-gray-500 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
            </div>
            <p class="text-gray-500 dark:text-gray-400 text-center">Videos no configurados</p>
            <p class="text-gray-400 dark:text-gray-500 text-sm text-center mt-1">Agrega videos desde el panel de administración</p>
        </div>
    @endif
</x-landing.elements> 