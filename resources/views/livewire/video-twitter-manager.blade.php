<div>
    @if(is_null($previewEmbed))
    <div class="mx-auto p-6 bg-white shadow-lg rounded-lg w-full">
        <div class="flex flex-col gap-4 w-full bg-gray-100 shadow rounded-lg p-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $editingEmbedIndex !== null ? 'Editar Contenido Embebido' : 'Agregar Contenido Embebido' }}</h5>
                @if ($editingEmbedIndex !== null)
                    <button wire:click="cancelEdit" class="btn btn-outline-secondary">Cancelar Edición</button>
                @endif
            </div>

            @if(session()->has('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if(session()->has('message') && is_null($previewEmbed))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        {{ session('message') }}
                    </div>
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
                    <input type="text" wire:model="embedWidth" placeholder="100%, 500px, 50vw, 30em, 1/2..." class="w-full border rounded-lg p-2">
                    <p class="text-xs text-gray-500 mt-1">Acepta cualquier unidad CSS (px, %, vw, em) o fracciones (1/2)</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alto</label>
                    <input type="text" wire:model="embedHeight" placeholder="600px, 80%, 50vh, 20em, 2/3..." class="w-full border rounded-lg p-2">
                    <p class="text-xs text-gray-500 mt-1">Acepta cualquier unidad CSS (px, %, vh, em) o fracciones (2/3)</p>
                </div>
            </div>

            <button wire:click="addEmbed" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg mt-2 text-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1" viewBox="0 0 20 20" fill="currentColor">
                    @if($editingEmbedIndex !== null)
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    @else
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
                    @endif
                </svg>
                @if($editingEmbedIndex !== null)
                    Actualizar Contenido
                @else
                    Agregar Contenido
                @endif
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
        
        <!-- Mostrar mensaje de actualización -->
        @if(session()->has('message'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('message') }}
            </div>
        </div>
        @endif
        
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
                
                <!-- Acciones adicionales -->
                <div class="mt-3 flex gap-2">
                    <button wire:click="editEmbed({{ $previewEmbed }})" class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded-lg flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Editar
                    </button>
                    <button onclick="copyEmbedCode({{ $previewEmbed }})" class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                        </svg>
                        Copiar Código
                    </button>
                    <button onclick="openQuickEditModal({{ $previewEmbed }})" class="px-3 py-1 bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        Edición Rápida
                    </button>
                </div>
            </div>
            
            <div class="border-t pt-4">
                <!-- Renderizado seguro del código HTML embebido -->
                @if($embeds[$previewEmbed]['type'] === 'twitter')
                <div id="twitter-embed-container" style="min-height:600px;">
                    {!! $embeds[$previewEmbed]['code'] !!}
                </div>
                @elseif($embeds[$previewEmbed]['type'] === 'instagram')
                <div class="instagram-embed-container" style="width: {{ $embeds[$previewEmbed]['width'] }}; max-width: 100%;">
                    {!! $embeds[$previewEmbed]['code'] !!}
                </div>
                @elseif($embeds[$previewEmbed]['type'] === 'tiktok')
                <div class="tiktok-embed-container" style="width: {{ $embeds[$previewEmbed]['width'] }}; max-width: 100%;">
                    {!! $embeds[$previewEmbed]['code'] !!}
                </div>
                @else
                <div class="embed-container" id="embed-container-{{ $previewEmbed }}" style="width: {{ $embeds[$previewEmbed]['width'] }}; height: {{ $embeds[$previewEmbed]['height'] }};">
                    {!! $embeds[$previewEmbed]['code'] !!}
                </div>
                @endif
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
            margin-bottom: 20px;
        }
        
        .embed-container iframe,
        .embed-container blockquote {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        /* Contenedor para Instagram */
        .instagram-embed-container {
            width: 100%;
            min-height: 450px;
            margin-bottom: 20px;
        }
        
        /* Contenedor para TikTok */
        .tiktok-embed-container {
            width: 100%;
            min-height: 600px;
            margin-bottom: 20px;
        }
        
        /* Estilos específicos para embeds sociales */
        .instagram-media, 
        .tiktok-embed {
            margin: 0 auto !important;
        }
    </style>
    
    <!-- Modal de edición rápida -->
    <div id="quickEditModal" class="fixed inset-0 bg-gray-800 bg-opacity-75 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Edición Rápida</h3>
                <button onclick="closeQuickEditModal()" class="text-gray-500 hover:text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Título descriptivo</label>
                <input type="text" id="quickEditTitle" class="w-full border rounded-lg p-2">
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ancho</label>
                    <input type="text" id="quickEditWidth" placeholder="100%, 500px, 50vw, 30em, 1/2..." class="w-full border rounded-lg p-2">
                    <p class="text-xs text-gray-500 mt-1">Acepta cualquier unidad CSS (px, %, vw, em) o fracciones (1/2)</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alto</label>
                    <input type="text" id="quickEditHeight" placeholder="600px, 80%, 50vh, 20em, 2/3..." class="w-full border rounded-lg p-2">
                    <p class="text-xs text-gray-500 mt-1">Acepta cualquier unidad CSS (px, %, vh, em) o fracciones (2/3)</p>
                </div>
            </div>
            
            <div class="flex justify-end gap-2">
                <button onclick="closeQuickEditModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-700 rounded-lg">
                    Cancelar
                </button>
                <button onclick="saveQuickEdit()" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg">
                    Guardar Cambios
                </button>
            </div>
        </div>
    </div>
    
    <!-- Script para el componente -->
    <script>
        // Variables para el modal
        let currentEditIndex = null;
        
        // Funciones para el modal de edición rápida
        function openQuickEditModal(index) {
            currentEditIndex = index;
            const modal = document.getElementById('quickEditModal');
            
            // Obtener los datos del embed directamente desde el componente
            const embed = @this.$wire.embeds[index];
            if (embed) {
                document.getElementById('quickEditTitle').value = embed.title;
                document.getElementById('quickEditWidth').value = embed.width;
                document.getElementById('quickEditHeight').value = embed.height;
            }
            
            // Mostrar el modal
            modal.classList.remove('hidden');
        }
        
        function closeQuickEditModal() {
            document.getElementById('quickEditModal').classList.add('hidden');
            currentEditIndex = null;
        }
        
        function saveQuickEdit() {
            if (currentEditIndex !== null) {
                // Obtener los valores
                const title = document.getElementById('quickEditTitle').value;
                const width = document.getElementById('quickEditWidth').value;
                const height = document.getElementById('quickEditHeight').value;
                
                // Llamar al método de Livewire para actualizar (Livewire 3)
                @this.$wire.updateEmbedQuick(currentEditIndex, title, width, height);
                
                // Cerrar el modal
                closeQuickEditModal();
            }
        }
        
        // Hooks de Livewire
        document.addEventListener('livewire:init', function() {
            // Evento específico para la adición de embeds
            Livewire.on('twitter-widget-added', event => {
                console.log("Embed añadido o actualizado", event);
            });
        });
        
        // Función para copiar el código al portapapeles
        function copyEmbedCode(index) {
            const embedCode = document.querySelector('.bg-gray-100 pre').innerText;
            navigator.clipboard.writeText(embedCode).then(function() {
                // Crear un elemento de notificación
                var notification = document.createElement('div');
                notification.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg';
                notification.textContent = '¡Código copiado al portapapeles!';
                document.body.appendChild(notification);
                
                // Eliminar la notificación después de 2 segundos
                setTimeout(function() {
                    notification.remove();
                }, 2000);
            }).catch(function(err) {
                console.error('Error al copiar: ', err);
                alert('No se pudo copiar el código. Inténtalo manualmente.');
            });
        }
    </script>
</div>
