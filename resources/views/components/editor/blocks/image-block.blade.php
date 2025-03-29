@props(['item', 'level' => 1])

<div 
    class="border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm overflow-hidden"
    x-data="{ blockItem: $props.item }"
>
    <!-- Vista previa de la imagen -->
    <template x-if="blockItem.image">
        <div class="relative aspect-video">
            <!-- Link wrapper si hay URL definida -->
            <template x-if="blockItem.url && blockItem.url.trim() !== ''">
                <a :href="blockItem.url" target="_blank" class="block w-full h-full">
                    <div class="absolute inset-0 bg-contain bg-center bg-no-repeat" :style="'background-image: url(' + blockItem.image + ')'"></div>
                    <div class="absolute top-0 right-0 m-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Link
                    </div>
                </a>
            </template>
            
            <!-- Imagen sin link -->
            <template x-if="!blockItem.url || blockItem.url.trim() === ''">
                <div class="absolute inset-0 bg-contain bg-center bg-no-repeat" :style="'background-image: url(' + blockItem.image + ')'"></div>
            </template>
        </div>
    </template>
    
    <!-- Mensaje cuando no hay imagen -->
    <template x-if="!blockItem.image">
        <div class="aspect-video flex flex-col justify-center items-center p-4 bg-zinc-50 dark:bg-zinc-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-zinc-400 dark:text-zinc-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 text-center">No hay imagen disponible</p>
        </div>
    </template>
    
    <!-- Pie con información -->
    <div class="p-3 border-t border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
        <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-zinc-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-xs" x-text="blockItem.alt || 'Sin descripción'"></span>
        </div>
        <div>
            <span class="text-xs text-zinc-400 dark:text-zinc-500" x-text="'Col: ' + (blockItem.colspan || 1)"></span>
        </div>
    </div>
</div> 