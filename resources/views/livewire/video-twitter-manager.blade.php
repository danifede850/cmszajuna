<div>
    @if(is_null($previewEmbed))
    <div class="mx-auto p-6 bg-white shadow-lg rounded-lg w-full">
        <div class="flex flex-col gap-4 w-full bg-gray-100 shadow rounded-lg p-4">
            <p class="text-lg font-semibold">Agregar Contenido Embebido</p>

            @if(session()->has('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div>
                <label class="block text-lg font-medium text-gray-700 mb-1">Ingresa la URL del contenido</label>
                <div class="flex gap-2">
                    <input type="url" wire:model="embedUrl" placeholder="https://www.youtube.com/watch?v=..." class="w-full border rounded-lg p-3 text-base">
                    <select wire:model="embedType" class="border rounded-lg p-3 bg-white">
                        <option value="youtube">YouTube</option>
                        <option value="twitter">Twitter</option>
                        <option value="instagram">Instagram</option>
                        <option value="tiktok">TikTok</option>
                    </select>
                </div>
                @error('embedUrl') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Título descriptivo</label>
                <input type="text" wire:model="embedTitle" placeholder="Título para identificar este contenido" class="w-full border rounded-lg p-2">
                @error('embedTitle') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ancho</label>
                    <input type="text" wire:model="embedWidth" placeholder="100%" class="w-full border rounded-lg p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alto</label>
                    <input type="text" wire:model="embedHeight" placeholder="400px" class="w-full border rounded-lg p-2">
                </div>
            </div>

            <button wire:click="addEmbed" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg mt-2 text-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
                </svg>
                Agregar Contenido
            </button>
        </div>

        <div class="mt-6">
            <h3 class="text-lg font-semibold mb-3">Contenido Embebido Agregado</h3>

            @if(count($embeds) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($embeds as $index => $embed)
                        <div class="border rounded-lg overflow-hidden shadow-md">
                            <div class="bg-gray-100 p-2 flex justify-between items-center">
                                <span class="font-medium">{{ $embed['title'] }}</span>
                                <div class="flex gap-2">
                                    <button wire:click="viewEmbed({{ $index }})" class="bg-blue-500 text-white p-1 rounded hover:bg-blue-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    <button wire:click="removeEmbed({{ $index }})" class="bg-red-500 text-white p-1 rounded hover:bg-red-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="p-3">
                                <div class="text-xs text-gray-500 mb-2">
                                    <span class="uppercase font-semibold">{{ $embed['type'] }}</span> | {{ $embed['url'] }}
                                </div>
                                <div class="truncate overflow-hidden max-h-32 bg-gray-100 p-2 rounded">
                                    <code class="text-xs text-gray-700">{{ $embed['code'] }}</code>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                    <p class="text-gray-500">No hay contenido embebido todavía. Agrega algunos utilizando el formulario de arriba.</p>
                </div>
            @endif
        </div>
    </div>
    @else
    <div class="w-full mx-auto">
        <!-- Barra superior con botón de regreso -->
        <div class="bg-white p-4 shadow-md mb-4 flex justify-between items-center">
            <h2 class="text-xl font-bold">Vista previa: {{ $embeds[$previewEmbed]['title'] }}</h2>
            <button wire:click="returnToEdit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                <i class="fa-solid fa-arrow-left mr-2"></i> Regresar a edición
            </button>
        </div>
        
        <!-- Contenido embebido -->
        <div class="bg-white p-6 shadow-lg rounded-lg">
            <div class="mb-4">
                <h3 class="text-lg font-semibold mb-2">{{ $embeds[$previewEmbed]['title'] }}</h3>
                <p class="text-sm text-gray-500">
                    <span class="uppercase font-semibold">{{ $embeds[$previewEmbed]['type'] }}</span> | 
                    <a href="{{ $embeds[$previewEmbed]['url'] }}" target="_blank" class="text-blue-500 hover:underline">
                        {{ $embeds[$previewEmbed]['url'] }}
                    </a>
                </p>
            </div>
            
            <div class="border-t pt-4">
                <!-- Renderizado seguro del código HTML embebido -->
                <div class="embed-container">
                    {!! $embeds[$previewEmbed]['code'] !!}
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t">
                <h4 class="font-semibold mb-2">Código HTML:</h4>
                <div class="bg-gray-100 p-3 rounded-lg overflow-x-auto">
                    <pre class="text-xs text-gray-700">{{ $embeds[$previewEmbed]['code'] }}</pre>
                </div>
            </div>
        </div>
    </div>
    @endif

    <style>
        /* Estilos para contenedores de embebidos */
        .embed-container {
            position: relative;
            padding-bottom: 56.25%; /* Proporción 16:9 para videos */
            height: 0;
            overflow: hidden;
            max-width: 100%;
        }
        
        .embed-container iframe,
        .embed-container blockquote {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        /* Ajuste para Twitter y otros embebidos que no son iframe */
        .embed-container .twitter-tweet,
        .embed-container .instagram-media,
        .embed-container .tiktok-embed {
            margin: 0 !important;
            min-width: 0 !important;
        }
    </style>
</div>
