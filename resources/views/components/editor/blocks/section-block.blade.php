@props(['item', 'level' => 1])

<div 
    class="p-4 border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm"
    x-data="{ blockItem: $props.item }"
>
    <!-- Encabezado de la sección -->
    <div class="flex justify-between items-center mb-3">
        <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-zinc-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
            </svg>
            <h3 class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                Sección <span class="text-xs font-normal text-zinc-500">(<span x-text="blockItem.columns"></span> columnas)</span>
            </h3>
        </div>
        
        <!-- Botón para añadir dentro de esta sección -->
        <button 
            @click.stop="$dispatch('update-parent-id', { parentId: blockItem.id })" 
            class="text-zinc-500 hover:text-blue-500 dark:text-zinc-400 dark:hover:text-blue-400"
            title="Añadir contenido dentro de esta sección"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
        </button>
    </div>
    
    <!-- Contenido de la sección con grid -->
    <div :class="'grid grid-cols-'+blockItem.columns+' gap-4'">
        <!-- Renderizar contenido solo si hay datos -->
        <template x-if="blockItem.data && blockItem.data.length > 0">
            <template x-for="(nestedItem, index) in blockItem.data" :key="nestedItem.id">
                <div :class="'col-span-' + (nestedItem.colspan || 1)">
                    <!-- Renderizar recursivamente usando component-wrapper -->
                    <x-editor.component-wrapper :item="nestedItem" :level="$level + 1" />
                </div>
            </template>
        </template>
        
        <!-- Mensaje cuando no hay elementos -->
        <template x-if="!blockItem.data || blockItem.data.length === 0">
            <div :class="'col-span-' + blockItem.columns" class="flex flex-col items-center justify-center py-6 px-4 border border-dashed border-zinc-300 dark:border-zinc-600 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-zinc-400 dark:text-zinc-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Esta sección está vacía. Añade contenido haciendo clic en el botón "+" de arriba.</p>
            </div>
        </template>
    </div>
</div> 