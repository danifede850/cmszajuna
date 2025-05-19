<div>
    @if($showModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 px-4 py-6 sm:px-0">
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-xl w-full max-w-4xl h-[70vh] max-h-[600px] overflow-hidden flex flex-col">
                <div class="p-4 border-b border-gray-200 dark:border-zinc-700 flex justify-between items-center bg-gray-100 dark:bg-zinc-700">
                    <h2 class="text-lg font-semibold dark:text-white">Seleccionar imagen</h2>
                    <button 
                        type="button" 
                        wire:click="closeModal" 
                        class="bg-gray-200 hover:bg-gray-300 dark:bg-zinc-600 dark:hover:bg-zinc-500 text-gray-600 dark:text-zinc-200 rounded-full w-8 h-8 flex items-center justify-center transition-colors"
                        title="Cerrar"
                    >
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="p-3 border-b border-gray-200 dark:border-zinc-700 flex items-center space-x-2 bg-gray-50 dark:bg-zinc-700/30">
                    <button 
                        type="button"
                        wire:click="volverDirectorio"
                        title="Volver atrás"
                        @disabled(empty($currentPath))
                        class="px-2.5 py-1.5 text-sm bg-gray-200 dark:bg-zinc-600 dark:text-zinc-100 rounded hover:bg-gray-300 dark:hover:bg-zinc-500 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <i class="fas fa-arrow-left fa-fw"></i>
                    </button>
                    
                    <div class="text-sm text-gray-600 dark:text-zinc-300 flex items-center space-x-1.5 flex-wrap">
                        <span wire:click="navegarDirectorio('')" class="cursor-pointer hover:underline hover:text-blue-600 dark:hover:text-blue-400">Root</span>
                        @if($currentPath)
                            @foreach(explode('/', $currentPath) as $index => $folder)
                                <span class="text-gray-400 dark:text-zinc-500">/</span>
                                <span 
                                    wire:click="navegarDirectorio('{{ implode('/', array_slice(explode('/', $currentPath), 0, $index + 1)) }}')"
                                    class="cursor-pointer hover:underline hover:text-blue-600 dark:hover:text-blue-400"
                                >
                                    {{ $folder }}
                                </span>
                            @endforeach
                        @endif
                    </div>
                </div>
                
                <div class="flex-1 overflow-y-auto p-4">
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                        <!-- Directorios -->
                        @foreach($directorios as $directorio)
                            <div 
                                wire:click="navegarDirectorio('{{ $directorio['ruta'] }}')"
                                title="{{ $directorio['nombre'] }}"
                                class="cursor-pointer border border-gray-200 dark:border-zinc-600/80 rounded-md p-3 flex flex-col items-center justify-center text-center hover:bg-gray-100 dark:hover:bg-zinc-700/60 transition-colors aspect-square"
                            >
                                <div class="text-yellow-500 dark:text-yellow-400 mb-1.5">
                                    <i class="fas fa-folder fa-2x"></i>
                                </div>
                                <div class="w-full text-xs text-gray-700 dark:text-zinc-300 truncate">
                                    {{ $directorio['nombre'] }}
                                </div>
                            </div>
                        @endforeach
                        
                        <!-- Imágenes -->
                        @foreach($imagenes as $imagen)
                            <div class="cursor-pointer border border-gray-200 dark:border-zinc-600/80 rounded-md p-2 flex flex-col items-center group hover:border-blue-500 dark:hover:border-blue-500 transition-all duration-150 relative aspect-square justify-between">
                                <div class="w-full h-full flex items-center justify-center overflow-hidden mb-1.5">
                                    <img 
                                        src="{{ $imagen['url'] }}" 
                                        alt="{{ $imagen['nombre'] }}"
                                        title="{{ $imagen['nombre'] }}"
                                        class="max-w-full max-h-full object-contain rounded-sm"
                                    />
                                </div>
                                <div 
                                    wire:click="seleccionarImagen('{{ $imagen['url'] }}')"
                                    class="absolute inset-0 flex items-center justify-center bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-150 rounded-md"
                                >
                                    <button class="bg-blue-600 hover:bg-blue-700 text-white rounded-full w-10 h-10 flex items-center justify-center transform scale-75 group-hover:scale-100 transition-transform duration-150">
                                        <i class="fas fa-check fa-lg"></i>
                                    </button>
                                </div>
                                <div class="w-full text-xs text-gray-700 dark:text-zinc-300 truncate text-center">
                                    {{ $imagen['nombre'] }}
                                </div>
                            </div>
                        @endforeach
                        
                        @if(empty($imagenes) && empty($directorios))
                            <div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-500 dark:text-zinc-400">
                                <i class="fas fa-folder-open fa-3x mb-3"></i>
                                <p class="text-base">Este directorio está vacío</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="p-3 border-t border-gray-200 dark:border-zinc-700 flex justify-end bg-gray-50 dark:bg-zinc-700/30">
                    <button 
                        type="button" 
                        wire:click="closeModal" 
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 dark:bg-zinc-600 dark:hover:bg-zinc-500 dark:text-white rounded-md flex items-center transition-colors"
                    >
                        <i class="fas fa-times mr-2"></i>
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
