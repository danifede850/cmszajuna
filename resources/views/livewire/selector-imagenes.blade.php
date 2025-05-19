<div>
    @if($showModal)
        <div class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 px-4 py-6 sm:px-0">
            <div class="bg-zinc-900 rounded-lg shadow-xl w-full max-w-lg overflow-hidden flex flex-col">
                <div class="p-4 flex justify-between items-center">
                    <h2 class="text-lg font-medium text-white">Seleccionar imagen existente</h2>
                    <button 
                        type="button" 
                        wire:click="closeModal" 
                        class="text-zinc-400 hover:text-white"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <!-- Navegación -->
                <div class="px-4 py-2 mb-2">
                    <button 
                        type="button"
                        wire:click="volverDirectorio"
                        class="flex items-center text-zinc-300 hover:text-white mb-2 bg-zinc-800 rounded-lg w-full p-2"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>{{ empty($currentPath) ? 'Root' : basename($currentPath) }}</span>
                    </button>
                </div>
                
                <div class="px-4">
                    <div class="text-zinc-500 text-sm mb-1">Carpetas:</div>
                    <!-- Directorios -->
                    @foreach($directorios as $directorio)
                        <div 
                            wire:click="navegarDirectorio('{{ $directorio['ruta'] }}')"
                            class="flex items-center cursor-pointer bg-zinc-800 hover:bg-zinc-700 text-zinc-300 p-3 mb-2 rounded"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                            <span class="truncate">{{ $directorio['nombre'] }}</span>
                        </div>
                    @endforeach
                    
                    <div class="text-zinc-500 text-sm mt-4 mb-1">Imágenes:</div>
                    <!-- Imágenes -->
                    @if(count($imagenes) > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 mb-4">
                            @foreach($imagenes as $imagen)
                                <div 
                                    wire:click="seleccionarImagen('{{ $imagen['url'] }}')"
                                    class="cursor-pointer p-2 bg-zinc-800 hover:bg-zinc-700 rounded"
                                >
                                    <img 
                                        src="{{ $imagen['url'] }}" 
                                        alt="{{ $imagen['nombre'] }}"
                                        class="w-full aspect-square object-cover mb-1 rounded"
                                    />
                                    <p class="text-xs text-zinc-400 truncate">{{ $imagen['nombre'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-4 bg-zinc-800 rounded-lg text-center mb-4">
                            <p class="text-zinc-400">No hay imágenes en esta carpeta</p>
                        </div>
                    @endif
                </div>
                
                <div class="p-4 border-t border-zinc-700 flex justify-end bg-zinc-800">
                    <button 
                        type="button" 
                        wire:click="closeModal" 
                        class="px-4 py-2 text-zinc-300 hover:text-white"
                    >
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
