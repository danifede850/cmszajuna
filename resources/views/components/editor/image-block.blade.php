@props(['item'])

<div class="editor-item image-block relative" 
    :class="{ 'selected-item': selectedItem === '{{ $item['id'] }}' }"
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
    
    {{-- Contenido de la imagen - No se incluye botón para añadir elementos --}}
    <div class="image-content p-2 border border-zinc-200 dark:border-zinc-700 rounded">
        @if(isset($item['url']) && !empty($item['url']))
            <a href="{{ $item['url'] }}" target="_blank" class="block">
                <img src="{{ asset('storage/images/' . $item['image']) }}" 
                     alt="Imagen" 
                     class="max-w-full h-auto rounded transition-opacity hover:opacity-90">
            </a>
        @else
            <img src="{{ asset('storage/images/' . $item['image']) }}" 
                 alt="Imagen" 
                 class="max-w-full h-auto rounded">
        @endif
    </div>
</div> 