@props(['item', 'level' => 1])

<div 
    class="relative group border border-transparent transition-all duration-150 hover:border-gray-300 dark:hover:border-gray-600 rounded overflow-visible"
    @click.stop="selectItem(item.id)"
    :class="{ 'border-blue-400 dark:border-blue-400 ring-2 ring-blue-300 dark:ring-blue-700': selectedItem === item.id }"
    x-data="{ componentItem: $props.item }"
>
    <!-- Controles del componente - Visibles solo al hover o cuando está seleccionado -->
    <div 
        class="absolute -top-3 -right-3 flex invisible group-hover:visible z-10"
        :class="{ 'visible': selectedItem === item.id }"
    >
        <button 
            @click.stop="moveItem(item.id, 'up')" 
            title="Mover arriba"
            class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
        </button>
        
        <button 
            @click.stop="moveItem(item.id, 'down')" 
            title="Mover abajo"
            class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        
        <button 
            @click.stop="editItem(item.id)" 
            title="Editar propiedades"
            class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </button>
        
        <button 
            @click.stop="deleteItem(item.id)" 
            title="Eliminar"
            class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-red-500 dark:hover:text-red-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </div>

    <!-- Renderizar el componente según su tipo -->
    <div>
        <template x-if="item.type === 'section'">
            <x-editor.blocks.section-block :item="item" :level="$level" />
        </template>

        <template x-if="item.type === 'image'">
            <x-editor.blocks.image-block :item="item" />
        </template>

        <template x-if="item.type === 'video'">
            <x-editor.blocks.video-block :item="item" />
        </template>

        <!-- Componente genérico para tipos no reconocidos -->
        <template x-if="!['section', 'image', 'video'].includes(item.type)">
            <div class="p-4 border border-zinc-200 dark:border-zinc-700 rounded">
                <div class="flex items-center text-zinc-500 dark:text-zinc-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Componente desconocido: <span x-text="item.type"></span></span>
                </div>
            </div>
        </template>
    </div>
</div> 