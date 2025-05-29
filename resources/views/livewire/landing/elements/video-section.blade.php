<div class="w-full col-span-{{ $content['colspan'] ?? 12 }}">
    <div class="bg-white rounded-lg shadow-lg p-6 md:p-8">
        @if($content['videoPosition'] === 'right')
            <!-- Layout: Texto izquierda, Video derecha -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <!-- Contenido de texto -->
                <div class="space-y-6">
                    <!-- Botón informativo -->
                    <button class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium shadow-sm"
                            style="background-color: {{ stripslashes($content['buttonColor'] ?? '#22c55e') }}; color: {{ stripslashes($content['buttonTextColor'] ?? '#ffffff') }};">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ stripslashes($content['buttonText'] ?? '¿Qué es esto?') }}
                    </button>

                    <!-- Párrafos de contenido -->
                    <div class="space-y-4">
                        @if(isset($content['paragraphs']) && is_array($content['paragraphs']))
                            @foreach($content['paragraphs'] as $paragraph)
                                <p class="text-gray-700 leading-relaxed">
                                    {{ stripslashes($paragraph) }}
                                </p>
                            @endforeach
                        @else
                            <p class="text-gray-700 leading-relaxed">
                                {{ stripslashes($content['description'] ?? 'Contenido descriptivo del video.') }}
                            </p>
                        @endif

                        @if(isset($content['additionalText']) && !empty($content['additionalText']))
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ stripslashes($content['additionalText']) }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Video embebido -->
                <div class="relative">
                    @if(!empty($content['videoUrl']))
                        @php
                            $videoUrl = stripslashes($content['videoUrl']);
                            $embedUrl = $videoUrl;
                            
                            // Convertir URL de YouTube a embed
                            if (strpos($videoUrl, 'youtube.com/watch') !== false) {
                                $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $videoUrl);
                                $videoId = explode('&', $videoId)[0];
                                $embedUrl = "https://www.youtube.com/embed/" . $videoId;
                            }
                            
                            // Convertir URL de Vimeo a embed
                            if (strpos($videoUrl, 'vimeo.com') !== false) {
                                $videoId = str_replace(['https://vimeo.com/', 'http://vimeo.com/'], '', $videoUrl);
                                $embedUrl = "https://player.vimeo.com/video/" . $videoId;
                            }
                        @endphp
                        
                        <div class="relative w-full h-0 pb-[56.25%] rounded-lg overflow-hidden shadow-lg">
                            <iframe 
                                src="{{ $embedUrl }}"
                                class="absolute top-0 left-0 w-full h-full"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                title="{{ stripslashes($content['videoTitle'] ?? 'Video') }}">
                            </iframe>
                        </div>
                    @else
                        <!-- Placeholder cuando no hay video -->
                        <div class="relative w-full h-0 pb-[56.25%] bg-gray-200 rounded-lg overflow-hidden shadow-lg flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-gray-500 text-sm">{{ stripslashes($content['videoTitle'] ?? 'Video no disponible') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- Layout: Video izquierda, Texto derecha -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <!-- Video embebido -->
                <div class="relative">
                    @if(!empty($content['videoUrl']))
                        @php
                            $videoUrl = stripslashes($content['videoUrl']);
                            $embedUrl = $videoUrl;
                            
                            // Convertir URL de YouTube a embed
                            if (strpos($videoUrl, 'youtube.com/watch') !== false) {
                                $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $videoUrl);
                                $videoId = explode('&', $videoId)[0];
                                $embedUrl = "https://www.youtube.com/embed/" . $videoId;
                            }
                            
                            // Convertir URL de Vimeo a embed
                            if (strpos($videoUrl, 'vimeo.com') !== false) {
                                $videoId = str_replace(['https://vimeo.com/', 'http://vimeo.com/'], '', $videoUrl);
                                $embedUrl = "https://player.vimeo.com/video/" . $videoId;
                            }
                        @endphp
                        
                        <div class="relative w-full h-0 pb-[56.25%] rounded-lg overflow-hidden shadow-lg">
                            <iframe 
                                src="{{ $embedUrl }}"
                                class="absolute top-0 left-0 w-full h-full"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                title="{{ stripslashes($content['videoTitle'] ?? 'Video') }}">
                            </iframe>
                        </div>
                    @else
                        <!-- Placeholder cuando no hay video -->
                        <div class="relative w-full h-0 pb-[56.25%] bg-gray-200 rounded-lg overflow-hidden shadow-lg flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-gray-500 text-sm">{{ stripslashes($content['videoTitle'] ?? 'Video no disponible') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Contenido de texto -->
                <div class="space-y-6">
                    <!-- Botón informativo -->
                    <button class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium shadow-sm"
                            style="background-color: {{ stripslashes($content['buttonColor'] ?? '#22c55e') }}; color: {{ stripslashes($content['buttonTextColor'] ?? '#ffffff') }};">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ stripslashes($content['buttonText'] ?? '¿Qué es esto?') }}
                    </button>

                    <!-- Párrafos de contenido -->
                    <div class="space-y-4">
                        @if(isset($content['paragraphs']) && is_array($content['paragraphs']))
                            @foreach($content['paragraphs'] as $paragraph)
                                <p class="text-gray-700 leading-relaxed">
                                    {{ stripslashes($paragraph) }}
                                </p>
                            @endforeach
                        @else
                            <p class="text-gray-700 leading-relaxed">
                                {{ stripslashes($content['description'] ?? 'Contenido descriptivo del video.') }}
                            </p>
                        @endif

                        @if(isset($content['additionalText']) && !empty($content['additionalText']))
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ stripslashes($content['additionalText']) }}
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