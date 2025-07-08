<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-zinc-100 leading-tight">
            {{ __('Prueba de Streaming de Video') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-zinc-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white dark:bg-zinc-800">
                    
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-zinc-100 mb-4">
                            Instrucciones de Prueba
                        </h3>
                        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                            <ul class="text-sm text-blue-700 dark:text-blue-300 space-y-1">
                                <li>• Sube un video a través del gestor de archivos</li>
                                <li>• Verifica que se reproduzca en el navegador en lugar de descargarse</li>
                                <li>• Prueba formatos: MP4, WebM, OGG</li>
                                <li>• Verifica que funcionen los controles de video (play, pause, seek)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Gestor de archivos para subir videos -->
                    <div class="mb-8">
                        <h4 class="text-md font-medium text-gray-900 dark:text-zinc-100 mb-4">
                            Gestor de Archivos
                        </h4>
                                                 <div class="border border-gray-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                             @livewire('file-manager.file-manager', ['path' => 'videos', 'fileManagerMode' => 'normal'])
                         </div>
                         
                         <div class="mt-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                             <h5 class="font-medium text-green-800 dark:text-green-300 mb-2">
                                 ✅ Funcionalidad implementada
                             </h5>
                             <p class="text-sm text-green-700 dark:text-green-300">
                                 Cuando hagas clic en un archivo de video en el gestor de archivos arriba, 
                                 ahora se abrirá en un modal de visualización en lugar de descargarse automáticamente.
                             </p>
                         </div>
                    </div>

                    <!-- Ejemplos de video -->
                    @php
                        $videosDirectory = 'videos';
                        $videoFiles = [];
                        
                        if (Storage::disk('public')->exists($videosDirectory)) {
                            $files = Storage::disk('public')->files($videosDirectory);
                            foreach ($files as $file) {
                                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                if (in_array($extension, ['mp4', 'webm', 'ogg', 'avi', 'mov', 'mkv', 'flv', 'wmv'])) {
                                    $videoFiles[] = $file;
                                }
                            }
                        }
                    @endphp

                    @if(count($videoFiles) > 0)
                        <div class="mb-8">
                            <h4 class="text-md font-medium text-gray-900 dark:text-zinc-100 mb-4">
                                Videos Disponibles para Prueba
                            </h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($videoFiles as $videoFile)
                                    @php
                                        $videoUrl = \App\Helpers\VideoHelper::optimizedUrl($videoFile, 'public');
                                        $videoName = basename($videoFile);
                                        $videoExtension = strtoupper(pathinfo($videoFile, PATHINFO_EXTENSION));
                                    @endphp
                                    
                                    <div class="border border-gray-200 dark:border-zinc-700 rounded-lg p-4">
                                        <div class="mb-3">
                                            <h5 class="font-medium text-gray-900 dark:text-zinc-100">
                                                {{ $videoName }}
                                            </h5>
                                            <p class="text-sm text-gray-500 dark:text-zinc-400">
                                                Formato: {{ $videoExtension }} | 
                                                Tamaño: {{ number_format(Storage::disk('public')->size($videoFile) / 1024 / 1024, 2) }} MB
                                            </p>
                                        </div>
                                        
                                                                                 <!-- Video player con streaming optimizado -->
                                         <div class="relative w-full h-0 pb-[56.25%] bg-gray-100 dark:bg-zinc-700 rounded overflow-hidden">
                                             <video 
                                                 class="absolute top-0 left-0 w-full h-full object-contain"
                                                 controls
                                                 preload="metadata"
                                                 title="{{ $videoName }}"
                                             >
                                                 <source src="{{ $videoUrl }}" type="{{ \App\Helpers\VideoHelper::getMimeType($videoFile) }}">
                                                 Tu navegador no soporta el elemento de video.
                                             </video>
                                         </div>
                                         
                                         <!-- Botón para abrir en modal -->
                                         <div class="mt-2">
                                             <button 
                                                 onclick="openVideoInModal('{{ $videoUrl }}', '{{ $videoName }}', '{{ number_format(Storage::disk('public')->size($videoFile) / 1024 / 1024, 2) }} MB')"
                                                 class="w-full px-3 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition-colors">
                                                 <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 002 2v8a2 2 0 002 2z"></path>
                                                 </svg>
                                                 Ver en Modal
                                             </button>
                                         </div>
                                        
                                        <!-- Enlaces de descarga directa para comparar -->
                                        <div class="mt-3 text-sm">
                                            <div class="flex flex-wrap gap-2">
                                                <a 
                                                    href="{{ $videoUrl }}" 
                                                    target="_blank"
                                                    class="inline-flex items-center px-3 py-1 border border-green-300 text-green-700 bg-green-50 dark:bg-green-900/20 dark:text-green-300 dark:border-green-700 rounded-md hover:bg-green-100 dark:hover:bg-green-900/40 transition-colors"
                                                >
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h1m4 0h1m-6 8a9 9 0 110-18 9 9 0 010 18z"></path>
                                                    </svg>
                                                    Streaming URL
                                                </a>
                                                
                                                <a 
                                                    href="{{ Storage::disk('public')->url($videoFile) }}" 
                                                    target="_blank"
                                                    class="inline-flex items-center px-3 py-1 border border-gray-300 text-gray-700 bg-gray-50 dark:bg-zinc-700 dark:text-zinc-300 dark:border-zinc-600 rounded-md hover:bg-gray-100 dark:hover:bg-zinc-600 transition-colors"
                                                >
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    URL Directa
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="bg-gray-50 dark:bg-zinc-700 rounded-lg p-6">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-zinc-100">
                                    No hay videos disponibles
                                </h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-zinc-400">
                                    Sube algunos videos usando el gestor de archivos de arriba para probar el streaming.
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Información técnica -->
                    <div class="mt-8 bg-gray-50 dark:bg-zinc-700 rounded-lg p-4">
                        <h4 class="text-md font-medium text-gray-900 dark:text-zinc-100 mb-3">
                            Información Técnica
                        </h4>
                        <div class="space-y-2 text-sm text-gray-600 dark:text-zinc-300">
                            <p><strong>Controlador:</strong> VideoStreamController</p>
                            <p><strong>Ruta:</strong> /video/stream/{disk}/{path}</p>
                            <p><strong>Características:</strong></p>
                            <ul class="ml-4 space-y-1">
                                <li>• Headers HTTP correctos para streaming</li>
                                <li>• Soporte para Range Requests (video seeking)</li>
                                <li>• Content-Type específico por formato</li>
                                <li>• Streaming en chunks para archivos grandes</li>
                                <li>• Cache headers para optimización</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Video -->
    <div id="videoModal" 
         class="fixed inset-0 z-50 overflow-y-auto hidden"
         style="display: none;">
        
                 <!-- Overlay -->
         <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity"
              onclick="closeVideoModal()"></div>
        
        <!-- Modal -->
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-4xl transform overflow-hidden rounded-lg bg-white dark:bg-zinc-800 shadow-xl transition-all"
                 @click.stop>
                 
                <!-- Header -->
                <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-zinc-700">
                    <div class="flex-1 min-w-0">
                        <h3 id="modalVideoTitle" class="text-lg font-medium text-gray-900 dark:text-zinc-100 truncate">
                            Video
                        </h3>
                        <p id="modalVideoSize" class="text-sm text-gray-500 dark:text-zinc-400">
                        </p>
                    </div>
                    
                    <button onclick="closeVideoModal()" 
                            class="ml-4 text-gray-400 hover:text-gray-600 dark:hover:text-zinc-300 transition-colors">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Video Content -->
                <div class="p-6">
                    <div class="relative w-full h-0 pb-[56.25%] bg-black rounded-lg overflow-hidden">
                        <video id="modalVideo"
                               class="absolute top-0 left-0 w-full h-full"
                               controls
                               preload="metadata"
                               controlsList="nodownload"
                               disablePictureInPicture
                               oncontextmenu="return false;"
                               style="object-fit: contain;">
                            Tu navegador no soporta la reproducción de videos.
                        </video>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-gray-50 dark:bg-zinc-700 px-6 py-3 flex justify-between items-center">
                    <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-zinc-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Usa los controles del reproductor para navegar por el video</span>
                    </div>
                    
                    <div class="flex space-x-2">
                        <a id="modalDownloadLink"
                           href="#" 
                           download
                           class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-zinc-600 text-sm font-medium rounded-md text-gray-700 dark:text-zinc-300 bg-white dark:bg-zinc-800 hover:bg-gray-50 dark:hover:bg-zinc-700 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Descargar
                        </a>
                        
                        <button onclick="closeVideoModal()"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Font Awesome para los iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- JavaScript para el modal de video -->
    <script>
        function openVideoInModal(videoUrl, videoTitle, videoSize) {
            // Configurar el modal
            document.getElementById('modalVideoTitle').textContent = videoTitle;
            document.getElementById('modalVideoSize').textContent = 'Tamaño: ' + videoSize;
            
            // Configurar el video
            const video = document.getElementById('modalVideo');
            video.src = videoUrl;
            
            // Configurar el enlace de descarga
            const downloadLink = document.getElementById('modalDownloadLink');
            downloadLink.href = videoUrl;
            downloadLink.download = videoTitle;
            
            // Mostrar el modal
            const modal = document.getElementById('videoModal');
            modal.classList.remove('hidden');
            modal.style.display = 'block';
            
            // Prevenir scroll del body
            document.body.style.overflow = 'hidden';
        }
        
        function closeVideoModal() {
            const modal = document.getElementById('videoModal');
            const video = document.getElementById('modalVideo');
            
            // Pausar y limpiar el video
            video.pause();
            video.src = '';
            
            // Ocultar el modal
            modal.classList.add('hidden');
            modal.style.display = 'none';
            
            // Restaurar scroll del body
            document.body.style.overflow = '';
        }
        
        // Cerrar modal con ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeVideoModal();
            }
        });
    </script>
</x-layouts.app> 