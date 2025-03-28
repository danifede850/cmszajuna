@props(['item'])

<div class="editor-item section-block relative border border-zinc-200 dark:border-zinc-700 rounded p-4 mb-4"
    :class="{ 'selected-item border-blue-500 dark:border-blue-400': selectedItem === '{{ $item['id'] }}' }"
    @click.stop="selectedItem = '{{ $item['id'] }}'">
    
    {{-- Toolbar de edición (visible cuando el elemento está seleccionado) --}}
    <div x-show="selectedItem === '{{ $item['id'] }}'" class="absolute top-0 right-0 flex bg-white dark:bg-zinc-800 rounded shadow z-10 p-1">
        <button @click.stop="editItem('{{ $item['id'] }}')" class="p-1 text-zinc-600 hover:text-blue-600 dark:text-zinc-300 dark:hover:text-blue-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
            </svg>
        </button>
        <button @click.stop="moveItem('{{ $item['id'] }}', 'up')" class="p-1 text-zinc-600 hover:text-blue-600 dark:text-zinc-300 dark:hover:text-blue-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
        </button>
        <button @click.stop="moveItem('{{ $item['id'] }}', 'down')" class="p-1 text-zinc-600 hover:text-blue-600 dark:text-zinc-300 dark:hover:text-blue-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <button @click.stop="deleteItem('{{ $item['id'] }}')" class="p-1 text-zinc-600 hover:text-red-600 dark:text-zinc-300 dark:hover:text-red-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </div>
    
    {{-- Contenido de la sección --}}
    @if(isset($item['data']) && is_array($item['data']) && count($item['data']) > 0)
        <div class="grid grid-cols-{{ $item['columns'] ?? 1 }} gap-4">
            @foreach($item['data'] as $childItem)
                <x-editor.render-item :item="$childItem" />
            @endforeach
        </div>
    @else
        <div class="flex items-center justify-center p-4 bg-zinc-50 dark:bg-zinc-800 rounded border border-dashed border-zinc-300 dark:border-zinc-600">
            <p class="text-zinc-500 dark:text-zinc-400">Sección vacía - Arrastra elementos aquí</p>
        </div>
    @endif
    
    {{-- Botón para añadir elementos dentro de esta sección (este componente siempre es section, así que no necesitamos verificación adicional) --}}
    <div x-show="selectedItem === '{{ $item['id'] }}'" class="mt-2 flex justify-center">
        <div class="inline-flex rounded-md shadow-sm" role="group">
            <button @click.stop="$dispatch('update-parent-id', { parentId: '{{ $item['id'] }}' })" 
                    class="px-3 py-1 text-xs font-medium text-zinc-700 bg-white border border-zinc-200 rounded-lg hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-zinc-700 dark:border-zinc-600 dark:text-white dark:hover:text-white dark:hover:bg-zinc-600 dark:focus:ring-blue-500 dark:focus:text-white">
                <span class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Añadir elemento
                </span>
            </button>
        </div>
    </div>
</div> 