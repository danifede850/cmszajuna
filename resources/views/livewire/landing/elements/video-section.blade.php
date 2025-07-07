<div class="col-span-{{ $content['colspan'] ?? 1 }}">
    <!-- Vista previa del VideoSection con el mismo estilo que el editor -->
    <div class="border border-black rounded-lg shadow-lg p-6 relative" style="overflow: visible;">
        @if($content['videoPosition'] === 'right')
            <!-- Layout: Texto izquierda, Video derecha -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                <!-- Contenido de texto -->
                <div class="space-y-4">
                    <!-- Párrafos de contenido -->
                    <div class="space-y-3" 
                         style="font-family: {{ ($content['fontFamily'] ?? 'system') === 'system' ? 'system-ui, -apple-system, sans-serif' : ($content['fontFamily'] ?? 'sans-serif') }}; 
                                font-size: {{ $content['textSize'] ?? 16 }}px; 
                                color: {{ $content['textColor'] ?? '#374151' }}; 
                                text-align: {{ $content['textAlign'] ?? 'left' }}; 
                                line-height: {{ $content['lineHeight'] ?? '1.5' }}; 
                                font-weight: {{ $content['fontWeight'] ?? 'normal' }};">
                        @if(isset($content['paragraphs']) && is_array($content['paragraphs']))
                            @foreach($content['paragraphs'] as $paragraph)
                                <p class="leading-relaxed">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', stripslashes($paragraph)) !!}</p>
                            @endforeach
                        @else
                            <p class="leading-relaxed">
                                {!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', stripslashes($content['description'] ?? 'Contenido descriptivo del video.')) !!}
                            </p>
                        @endif

                        @if(isset($content['additionalText']) && !empty($content['additionalText']))
                            <p class="leading-relaxed" 
                               style="font-size: {{ intval($content['additionalTextSize'] ?? 14) }}px; 
                                      color: {{ e($content['additionalTextColor'] ?? '#6b7280') }};">
                                {!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', stripslashes($content['additionalText'])) !!}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Video embebido o placeholder -->
                <div class="relative">
                    <!-- Botón "¿Qué es esto?" posicionado sobre el video -->
                    <div class="flex items-center" style="position: absolute; top: -10%; left: -10%; z-index: 20;">
                        <!-- Círculo verde con icono -->
                        <div class="w-9 h-9 bg-green-500 rounded-full flex items-center justify-center" style="position: relative; left: 10px; z-index: 11;">
                            @if(!empty($content['selectedZajunaIcon']))
                                <i class="{{ $content['selectedZajunaIcon'] }} text-white" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @elseif(!empty($content['buttonIcon']))
                                <img src="{{ $content['buttonIcon'] }}" alt="Icono" class="w-5 h-5 object-contain">
                            @else
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @endif
                        </div>
                        <!-- Texto del botón -->
                        <div class="px-3 py-1.5 text-sm font-medium rounded-r-xl"
                             style="background-color: #04324d; color: white;">
                            {{ stripslashes($content['buttonText'] ?? '¿Qué es esto?') }}
                        </div>
                    </div>
                    
                    @if(!empty($content['videoUrl']))
                        @php
                            $videoUrl = stripslashes($content['videoUrl']);
                            $embedUrl = $videoUrl;
                            $isLocalVideo = false;
                            
                            // Convertir URL de YouTube a embed
                            if (strpos($videoUrl, 'youtube.com/watch') !== false) {
                                $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $videoUrl);
                                $videoId = explode('&', $videoId)[0];
                                $embedUrl = "https://www.youtube.com/embed/" . $videoId;
                            }
                            // Convertir URL de Vimeo a embed
                            elseif (strpos($videoUrl, 'vimeo.com') !== false) {
                                $videoId = str_replace(['https://vimeo.com/', 'http://vimeo.com/'], '', $videoUrl);
                                $embedUrl = "https://player.vimeo.com/video/" . $videoId;
                            }
                            // Verificar si es un video local
                            else {
                                $extension = strtolower(pathinfo($videoUrl, PATHINFO_EXTENSION));
                                $videoExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'mkv'];
                                if (in_array($extension, $videoExtensions) || strpos($videoUrl, '/storage/') !== false) {
                                    $isLocalVideo = true;
                                }
                            }
                        @endphp
                        
                        <div class="relative w-full h-0 pb-[56.25%] rounded-lg overflow-hidden shadow-lg">
                            @if($isLocalVideo)
                                <video 
                                    class="absolute top-0 left-0 w-full h-full object-cover"
                                    controls
                                    preload="metadata"
                                    title="{{ stripslashes($content['videoTitle'] ?? 'Video') }}">
                                    <source src="{{ $embedUrl }}" type="video/mp4">
                                    <source src="{{ $embedUrl }}" type="video/webm">
                                    <source src="{{ $embedUrl }}" type="video/ogg">
                                    Tu navegador no soporta el elemento de video.
                                </video>
                            @else
                                <iframe 
                                    src="{{ $embedUrl }}"
                                    class="absolute top-0 left-0 w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                    title="{{ stripslashes($content['videoTitle'] ?? 'Video') }}">
                                </iframe>
                            @endif
                        </div>
                    @else
                        <div class="relative w-full h-0 pb-[56.25%] bg-gray-200 rounded-lg overflow-hidden shadow-lg">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 002 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-gray-500 text-sm">Sin video configurado</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- Layout: Video izquierda, Texto derecha -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                <!-- Video embebido o placeholder -->
                <div class="relative">
                    <!-- Botón "¿Qué es esto?" posicionado sobre el video -->
                    <div class="flex items-center" style="position: absolute; top: -10%; left: -10%; z-index: 20;">
                        <!-- Círculo verde con icono -->
                        <div class="w-9 h-9 bg-green-500 rounded-full flex items-center justify-center" style="position: relative; left: 10px; z-index: 11;">
                            @if(!empty($content['selectedZajunaIcon']))
                                <i class="{{ $content['selectedZajunaIcon'] }} text-white" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @elseif(!empty($content['buttonIcon']))
                                <img src="{{ $content['buttonIcon'] }}" alt="Icono" class="w-5 h-5 object-contain">
                            @else
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @endif
                        </div>
                        <!-- Texto del botón -->
                        <div class="px-3 py-1.5 text-sm font-medium rounded-r-xl"
                             style="background-color: #04324d; color: white;">
                            {{ stripslashes($content['buttonText'] ?? '¿Qué es esto?') }}
                        </div>
                    </div>
                    
                    @if(!empty($content['videoUrl']))
                        @php
                            $videoUrl = stripslashes($content['videoUrl']);
                            $embedUrl = $videoUrl;
                            $isLocalVideo = false;
                            
                            // Convertir URL de YouTube a embed
                            if (strpos($videoUrl, 'youtube.com/watch') !== false) {
                                $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $videoUrl);
                                $videoId = explode('&', $videoId)[0];
                                $embedUrl = "https://www.youtube.com/embed/" . $videoId;
                            }
                            // Convertir URL de Vimeo a embed
                            elseif (strpos($videoUrl, 'vimeo.com') !== false) {
                                $videoId = str_replace(['https://vimeo.com/', 'http://vimeo.com/'], '', $videoUrl);
                                $embedUrl = "https://player.vimeo.com/video/" . $videoId;
                            }
                            // Verificar si es un video local
                            else {
                                $extension = strtolower(pathinfo($videoUrl, PATHINFO_EXTENSION));
                                $videoExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'mkv'];
                                if (in_array($extension, $videoExtensions) || strpos($videoUrl, '/storage/') !== false) {
                                    $isLocalVideo = true;
                                }
                            }
                        @endphp
                        
                        <div class="relative w-full h-0 pb-[56.25%] rounded-lg overflow-hidden shadow-lg">
                            @if($isLocalVideo)
                                <video 
                                    class="absolute top-0 left-0 w-full h-full object-cover"
                                    controls
                                    preload="metadata"
                                    title="{{ stripslashes($content['videoTitle'] ?? 'Video') }}">
                                    <source src="{{ $embedUrl }}" type="video/mp4">
                                    <source src="{{ $embedUrl }}" type="video/webm">
                                    <source src="{{ $embedUrl }}" type="video/ogg">
                                    Tu navegador no soporta el elemento de video.
                                </video>
                            @else
                                <iframe 
                                    src="{{ $embedUrl }}"
                                    class="absolute top-0 left-0 w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                    title="{{ stripslashes($content['videoTitle'] ?? 'Video') }}">
                                </iframe>
                            @endif
                        </div>
                    @else
                        <div class="relative w-full h-0 pb-[56.25%] bg-gray-200 rounded-lg overflow-hidden shadow-lg">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 002 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-gray-500 text-sm">Sin video configurado</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Contenido de texto -->
                <div class="space-y-4">
                    <!-- Párrafos de contenido -->
                    <div class="space-y-3" 
                         style="font-family: {{ ($content['fontFamily'] ?? 'system') === 'system' ? 'system-ui, -apple-system, sans-serif' : (($content['fontFamily'] ?? 'sans-serif') === 'serif' ? 'serif' : (($content['fontFamily'] ?? 'sans-serif') === 'monospace' ? 'monospace' : (($content['fontFamily'] ?? 'sans-serif') === 'cursive' ? 'cursive' : (($content['fontFamily'] ?? 'sans-serif') === 'fantasy' ? 'fantasy' : 'sans-serif')))) }}; 
                                font-size: {{ intval($content['textSize'] ?? 16) }}px; 
                                color: {{ e($content['textColor'] ?? '#374151') }}; 
                                text-align: {{ e($content['textAlign'] ?? 'left') }}; 
                                line-height: {{ e($content['lineHeight'] ?? '1.5') }}; 
                                font-weight: {{ e($content['fontWeight'] ?? 'normal') }};">
                        @if(isset($content['paragraphs']) && is_array($content['paragraphs']))
                            @foreach($content['paragraphs'] as $paragraph)
                                <p class="leading-relaxed">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', stripslashes($paragraph)) !!}</p>
                            @endforeach
                        @else
                            <p class="leading-relaxed">
                                {!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', stripslashes($content['description'] ?? 'Contenido descriptivo del video.')) !!}
                            </p>
                        @endif

                        @if(isset($content['additionalText']) && !empty($content['additionalText']))
                            <p class="leading-relaxed" 
                               style="font-size: {{ intval($content['additionalTextSize'] ?? 14) }}px; 
                                      color: {{ e($content['additionalTextColor'] ?? '#6b7280') }};">
                                {!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', stripslashes($content['additionalText'])) !!}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    /* Estilos específicos para VideoSection */
    .video-section-container {
        transition: all 0.3s ease;
    }
    
    .video-section-container:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    /* Responsive adjustments */
    @media (max-width: 1024px) {
        .video-section-container .grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
    }
    
    /* Video responsive */
    .video-wrapper {
        position: relative;
        width: 100%;
        height: 0;
        padding-bottom: 56.25%; /* 16:9 aspect ratio */
    }
    
    .video-wrapper iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
</style>
@endpush 