@props([
    'show' => false,
    'videoUrl' => '',
    'videoTitle' => 'Video',
    'videoSize' => '',
    'altText' => '',
    'maxWidth' => '4xl'
])

<div x-data="{ show: @js($show) }" 
     x-show="show" 
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     @keydown.escape.window="show = false"
     style="display: none;">
    
    <!-- Overlay -->
    <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity"
         @click="show = false"></div>
    
    <!-- Modal -->
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-{{ $maxWidth }} transform overflow-hidden rounded-lg bg-white dark:bg-zinc-800 shadow-xl transition-all"
             @click.stop>
             
            <!-- Header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-zinc-700">
                <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-zinc-100 truncate">
                        {{ $videoTitle }}
                    </h3>
                    @if($videoSize)
                        <p class="text-sm text-gray-500 dark:text-zinc-400">
                            Tamaño: {{ $videoSize }}
                        </p>
                    @endif
                </div>
                
                <button @click="show = false" 
                        class="ml-4 text-gray-400 hover:text-gray-600 dark:hover:text-zinc-300 transition-colors">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Video Content -->
            <div class="p-6">
                @if($videoUrl)
                    <div class="relative w-full h-0 pb-[56.25%] bg-black rounded-lg overflow-hidden">
                        <video 
                            class="absolute top-0 left-0 w-full h-full"
                            controls
                            preload="metadata"
                            controlsList="nodownload"
                            disablePictureInPicture
                            oncontextmenu="return false;"
                            style="object-fit: contain;"
                            title="{{ $videoTitle }}"
                            @if(!empty($altText)) aria-label="{{ e($altText) }}" @endif>
                            <source src="{{ $videoUrl }}" type="{{ \App\Helpers\VideoHelper::getMimeType($videoUrl) }}">
                            Tu navegador no soporta la reproducción de videos.
                            @if(!empty($altText))
                                <p>{{ e($altText) }}</p>
                            @endif
                        </video>
                    </div>
                @else
                    <div class="flex items-center justify-center h-48 bg-gray-100 dark:bg-zinc-700 rounded-lg">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 002 2v8a2 2 0 002 2z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500 dark:text-zinc-400">
                                No se pudo cargar el video
                            </p>
                        </div>
                    </div>
                @endif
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
                    @if($videoUrl)
                        <a href="{{ $videoUrl }}" 
                           download
                           class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-zinc-600 text-sm font-medium rounded-md text-gray-700 dark:text-zinc-300 bg-white dark:bg-zinc-800 hover:bg-gray-50 dark:hover:bg-zinc-700 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Descargar
                        </a>
                    @endif
                    
                    <button @click="show = false"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('videoModal', () => ({
        show: false,
        videoUrl: '',
        videoTitle: '',
        videoSize: '',
        
        openVideo(url, title = 'Video', size = '') {
            this.videoUrl = url;
            this.videoTitle = title;
            this.videoSize = size;
            this.show = true;
            
            // Prevenir scroll del body cuando el modal está abierto
            document.body.style.overflow = 'hidden';
        },
        
        closeVideo() {
            this.show = false;
            this.videoUrl = '';
            this.videoTitle = '';
            this.videoSize = '';
            
            // Restaurar scroll del body
            document.body.style.overflow = '';
        }
    }))
});
</script>
@endpush 