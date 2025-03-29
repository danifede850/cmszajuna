@props(['item', 'level' => 1])

<div 
    class="border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm overflow-hidden"
    x-data="{ blockItem: $props.item }"
>
    <!-- Vista previa del video -->
    <template x-if="blockItem.videoUrl">
        <div class="relative aspect-video">
            <iframe 
                class="absolute inset-0 w-full h-full" 
                :src="formatVideoUrl(blockItem.videoUrl)" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
        </div>
    </template>
    
    <!-- Mensaje cuando no hay URL de video -->
    <template x-if="!blockItem.videoUrl">
        <div class="aspect-video flex flex-col justify-center items-center p-4 bg-zinc-50 dark:bg-zinc-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-zinc-400 dark:text-zinc-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
            </svg>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 text-center">No hay video disponible</p>
        </div>
    </template>
    
    <!-- Pie con información -->
    <div class="p-3 border-t border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
        <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-zinc-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
            </svg>
            <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-xs" x-text="getVideoProvider(blockItem.videoUrl)"></span>
        </div>
        <div>
            <span class="text-xs text-zinc-400 dark:text-zinc-500" x-text="'Col: ' + (blockItem.colspan || 1)"></span>
        </div>
    </div>
</div> 