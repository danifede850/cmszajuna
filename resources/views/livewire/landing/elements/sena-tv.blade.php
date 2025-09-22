<x-landing.elements :content="$content">
    @if (!empty($content['src']))
        <!-- Layout de dos columnas como en la imagen -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Columna izquierda: Video principal -->
            <div class="relative">
                @if(!empty($currentVideo))
                    <iframe class="w-full aspect-video rounded-lg shadow-lg" 
                        src="{{ $currentVideo }}" 
                        title="{{ $currentTitle }}" 
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" 
                        allowfullscreen
                        wire:key="video-{{ $currentVideo }}">
                    </iframe>
                @else
                    <div class="w-full aspect-video bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                        <div class="text-center text-gray-500 dark:text-gray-400">
                            <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H3V8h18v8zM9 10v4l5-2-5-2z"/>
                            </svg>
                            <p>Selecciona un episodio para reproducir</p>
                        </div>
                    </div>
                @endif
                
                <!-- Título del video principal -->
                <div class="mt-4">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                        {{ $currentTitle }}
                    </h2>
                    @if(!empty($currentDescription))
                        <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                            {{ $currentDescription }}
                        </p>
                    @endif
                </div>
            </div>
            
            <!-- Columna derecha: Lista de episodios -->
            <div>
                @if(($content['showEpisodes'] ?? true) && !empty($content['episodes']))
                    <div class="space-y-3" style="scrollbar-width: thin; scrollbar-color: #10b981 #f3f4f6; overflow-y: auto; max-height: 400px;">
                        @foreach($content['episodes'] as $index => $episode)
                            <div class="bg-white dark:bg-gray-800 rounded-lg border {{ isset($episode['isMain']) && $episode['isMain'] ? 'border-green-500' : 'border-gray-200 dark:border-gray-700' }} hover:shadow-md transition-shadow cursor-pointer relative" 
                                 wire:click="selectEpisode({{ $index }})"
                                 wire:key="episode-{{ $index }}">
                                <div class="flex gap-3 p-3">
                                    <!-- Badge PRINCIPAL -->
                                    @if(isset($episode['isMain']) && $episode['isMain'])
                                        <div class="absolute top-2 left-2 z-10">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                                                PRINCIPAL
                                            </span>
                                        </div>
                                    @endif
                                    
                                    <!-- Thumbnail del episodio -->
                                    <div class="flex-shrink-0 relative">
                                        <div class="w-32 h-20 rounded-lg overflow-hidden relative bg-gray-200 dark:bg-gray-700">
                                            @php
                                                $thumbnailUrl = '';
                                                if (!empty($episode['url'])) {
                                                    // Extraer ID del video de YouTube
                                                    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^&\n?#]+)/', $episode['url'], $matches);
                                                    if (!empty($matches[1])) {
                                                        $videoId = $matches[1];
                                                        $thumbnailUrl = "https://img.youtube.com/vi/{$videoId}/mqdefault.jpg";
                                                    }
                                                }
                                            @endphp
                                            
                                            @if($thumbnailUrl)
                                                <!-- Miniatura real de YouTube -->
                                                <img src="{{ $thumbnailUrl }}" 
                                                     alt="Miniatura de {{ $episode['title'] }}"
                                                     class="w-full h-full object-cover"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <!-- Fallback si falla la imagen -->
                                                <div class="w-full h-full bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center" style="display: none;">
                                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H3V8h18v8zM9 10v4l5-2-5-2z"/>
                                                    </svg>
                                                </div>
                                            @else
                                                <!-- Placeholder cuando no hay URL -->
                                                <div class="w-full h-full bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H3V8h18v8zM9 10v4l5-2-5-2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            
                                            <!-- Logo SENA -->
                                            <div class="absolute top-1 left-1">
                                                <div class="w-6 h-6 bg-black bg-opacity-50 rounded-full flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                                                    </svg>
                                                </div>
                                            </div>
                                            
                                            <!-- Botón de play -->
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                <div class="w-12 h-12 bg-black bg-opacity-60 rounded-full flex items-center justify-center hover:bg-opacity-80 transition-all">
                                                    <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M8 5v14l11-7z"/>
                                                    </svg>
                                                </div>
                                            </div>
                                            
                                            <!-- Duración -->
                                            <div class="absolute bottom-1 right-1 bg-black bg-opacity-80 text-white text-xs px-2 py-0.5 rounded">
                                                {{ $episode['duration'] ?? '30:00' }}
                                            </div>
                                            
                                            <!-- Indicador de video actual -->
                                            @if($currentVideo === $this->getYouTubeEmbedUrl($episode['url']))
                                                <div class="absolute -top-1 -right-1">
                                                    <div class="w-4 h-4 bg-green-500 rounded-full flex items-center justify-center animate-pulse">
                                                        <div class="w-2 h-2 bg-white rounded-full"></div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Información del episodio -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-1 line-clamp-2 leading-tight">
                                            {{ $episode['title'] }}
                                        </h4>
                                        <p class="text-xs text-gray-600 dark:text-gray-400 line-clamp-3 leading-relaxed mb-2">
                                            {{ $episode['description'] }}
                                        </p>
                                        <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                                            <span class="flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                                </svg>
                                                SENA
                                            </span>
                                            @if(!empty($episode['date']))
                                                <span>{{ \Carbon\Carbon::parse($episode['date'])->diffForHumans() }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-gray-100 dark:bg-gray-800 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-600">
            <div class="text-gray-400 dark:text-gray-500 mb-3">
                <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H3V8h18v8zM9 10v4l5-2-5-2z"/>
                </svg>
            </div>
            <p class="text-gray-500 dark:text-gray-400 font-semibold text-lg">SENA TV no configurado</p>
            <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">El contenido educativo aparecerá aquí</p>
        </div>
    @endif
</x-landing.elements>
