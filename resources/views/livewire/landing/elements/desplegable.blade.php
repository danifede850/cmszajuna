<div class="bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100 p-4">
    <div class="flex items-center justify-between cursor-pointer" 
         x-data="{ open: false }" 
         @click="open = !open">
        <h3 class="font-medium text-gray-800">{{ $content['title'] ?? 'Título del desplegable' }}</h3>
        <span class="transform transition-transform" :class="open ? 'rotate-180' : ''">
            <flux:icon name="chevron-down" class="w-5 h-5 text-gray-500" />
        </span>
    </div>
    
    <div class="mt-2" x-data="{ open: false }" x-show="open" x-transition style="display: none;">
        <p class="text-gray-700">{{ $content['description'] ?? 'Contenido del desplegable' }}</p>
    </div>
</div> 