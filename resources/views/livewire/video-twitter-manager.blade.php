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

            <!-- Lista de contenido embebido -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base text-gray-700">
                        Contenido embebido
                    </h2>
                    <span class="text-xs text-gray-500">
                        {{ count($embeds) }} {{ count($embeds) == 1 ? 'elemento' : 'elementos' }}
                    </span>
                </div>

                @if(count($embeds) > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($embeds as $index => $embed)
                            <div class="border border-gray-100 rounded-md hover:border-gray-200 transition-colors">
                                <!-- Contenido principal -->
                                <div class="p-3">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-sm font-medium text-gray-800 line-clamp-1">{{ $embed['title'] }}</h3>
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-sm text-xs text-gray-500 bg-gray-50 ml-2">
                                            {{ strtoupper($embed['type']) }}
                                        </span>
                                    </div>
                                    
                                    <p class="text-xs text-gray-500 truncate mb-2">
                                        {{ Str::limit($embed['url'], 40) }}
                                    </p>
                                    
                                    <!-- Vista previa del código -->
                                    <div class="bg-gray-50 border border-gray-100 rounded p-2 h-12 overflow-hidden text-xs text-gray-500 relative">
                                        <div class="relative h-full overflow-hidden">
                                            <code class="block whitespace-pre-wrap">{{ Str::limit($embed['code'], 60) }}</code>
                                            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-gray-50"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Acciones -->
                                <div class="border-t border-gray-100 p-2 flex justify-between items-center">
                                    <div>
                                        <span class="text-xs text-gray-400">{{ Str::limit($embed['width'], 10) }} × {{ Str::limit($embed['height'], 10) }}</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <button wire:click="viewEmbed({{ $index }})" class="text-gray-400 hover:text-indigo-500 p-1" title="Ver">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        <button wire:click="editEmbed({{ $index }})" class="text-gray-400 hover:text-green-500 p-1" title="Editar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button wire:click="removeEmbed({{ $index }})" class="text-gray-400 hover:text-red-500 p-1" title="Eliminar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 border border-dashed border-gray-200 rounded-md">
                        <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">No hay contenido embebido todavía</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @else
    <div class="bg-white min-h-screen">
        <!-- Barra superior con botón de regreso -->
        <div class="border-b border-gray-100">
            <div class="max-w-5xl mx-auto px-4">
                <div class="flex justify-between items-center py-3">
                    <button wire:click="returnToEdit" class="text-sm text-gray-600 hover:text-gray-900 flex items-center">
                        <svg class="mr-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Volver
                    </button>
                    <h2 class="text-sm font-medium text-gray-700">{{ $embeds[$previewEmbed]['title'] }}</h2>
                    <span class="text-xs text-gray-500">
                        {{ strtoupper($embeds[$previewEmbed]['type']) }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Mostrar mensaje de actualización -->
        @if(session()->has('message'))
        <div class="max-w-5xl mx-auto px-4 pt-3">
            <div class="p-3 border-l-4 border-green-400 bg-white text-sm text-green-600">
                {{ session('message') }}
            </div>
        </div>
        @endif
        
        <!-- Contenido principal -->
        <div class="max-w-5xl mx-auto px-4 py-6">
            <div class="mb-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-medium text-gray-800">{{ $embeds[$previewEmbed]['title'] }}</h3>
                        <a href="{{ $embeds[$previewEmbed]['url'] }}" target="_blank" class="text-xs text-indigo-500 hover:text-indigo-700 mt-1 inline-block">
                            {{ $embeds[$previewEmbed]['url'] }}
                        </a>
                    </div>
                    <div class="mt-3 sm:mt-0 flex flex-wrap gap-2">
                        <button wire:click="editEmbed({{ $previewEmbed }})" class="inline-flex items-center px-3 py-1 text-xs bg-white border border-gray-200 rounded text-gray-700 hover:bg-gray-50">
                            <svg class="mr-1 h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Editar
                        </button>
                        <button onclick="copyEmbedCode({{ $previewEmbed }})" class="inline-flex items-center px-3 py-1 text-xs bg-white border border-gray-200 rounded text-gray-700 hover:bg-gray-50">
                            <svg class="mr-1 h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                            Copiar código
                        </button>
                        <button onclick="openQuickEditModal({{ $previewEmbed }})" class="inline-flex items-center px-3 py-1 text-xs bg-white border border-gray-200 rounded text-gray-700 hover:bg-gray-50">
                            <svg class="mr-1 h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                            Edición rápida
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Dimensiones -->
            <div class="flex items-center mb-4">
                <span class="text-xs text-gray-500">
                    <span class="font-medium">Dimensiones:</span> {{ $embeds[$previewEmbed]['width'] }} × {{ $embeds[$previewEmbed]['height'] }}
                </span>
            </div>
                
            <!-- Renderizado del contenido embebido -->
            <div class="mb-6 border border-gray-100 rounded overflow-hidden">
                @if($embeds[$previewEmbed]['type'] === 'twitter')
                <div id="twitter-embed-container" class="min-h-[500px] w-full bg-white">
                    {!! $embeds[$previewEmbed]['code'] !!}
                </div>
                @elseif($embeds[$previewEmbed]['type'] === 'instagram')
                <div class="instagram-embed-container bg-white" style="width: {{ $embeds[$previewEmbed]['width'] }}; max-width: 100%;">
                    {!! $embeds[$previewEmbed]['code'] !!}
                </div>
                @elseif($embeds[$previewEmbed]['type'] === 'tiktok')
                <div class="tiktok-embed-container bg-white" style="width: {{ $embeds[$previewEmbed]['width'] }}; max-width: 100%;">
                    {!! $embeds[$previewEmbed]['code'] !!}
                </div>
                @else
                <div class="embed-container bg-white" id="embed-container-{{ $previewEmbed }}" style="width: {{ $embeds[$previewEmbed]['width'] }}; height: {{ $embeds[$previewEmbed]['height'] }};">
                    {!! $embeds[$previewEmbed]['code'] !!} 
                </div>
                @endif
            </div>
            
            <!-- Código HTML -->
            <div class="mb-6">
                <div class="flex items-center mb-2">
                    <h4 class="text-sm font-medium text-gray-700">Código HTML</h4>
                </div>
                <div class="bg-gray-50 border border-gray-100 rounded-md overflow-hidden">
                    <div class="flex items-center justify-between px-3 py-2 border-b border-gray-100">
                        <span class="text-xs text-gray-400">HTML</span>
                        <button onclick="copyEmbedCode({{ $previewEmbed }})" class="text-xs text-gray-500 hover:text-gray-700 flex items-center">
                            <svg class="mr-1 h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Copiar
                        </button>
                    </div>
                    <div class="p-3 overflow-x-auto">
                        <pre class="text-xs text-gray-600 whitespace-pre-wrap"><code>{{ $embeds[$previewEmbed]['code'] }}</code></pre>
                    </div>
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
            margin-bottom: 0;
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
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0;
        }
        
        /* Contenedor para TikTok */
        .tiktok-embed-container {
            width: 100%;
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0;
        }
        
        /* Estilos específicos para embeds sociales */
        .instagram-media, 
        .tiktok-embed {
            margin: 0 auto !important;
            max-width: 100% !important;
        }
        
        /* Transiciones suaves para interacciones */
        button {
            transition: all 0.15s ease;
        }
        
        /* Texto truncado en múltiples líneas con ellipsis */
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    
    <!-- Modal de edición rápida -->
    <div id="quickEditModal" class="fixed inset-0 bg-black bg-opacity-30 hidden flex items-center justify-center z-50 transition-opacity duration-200">
        <div class="bg-white rounded-md overflow-hidden w-full max-w-md mx-4 transform transition-all">
            <div class="px-4 py-3 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-gray-700">Edición rápida</h3>
                    <button onclick="closeQuickEditModal()" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            
            <div class="p-4">
                <div class="space-y-3">
                    <div>
                        <label for="quickEditTitle" class="block text-xs text-gray-600 mb-1">Título descriptivo</label>
                        <input type="text" id="quickEditTitle" class="w-full border border-gray-200 rounded px-3 py-2 text-sm focus:outline-none focus:border-indigo-400">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="quickEditWidth" class="block text-xs text-gray-600 mb-1">Ancho</label>
                            <input type="text" id="quickEditWidth" class="w-full border border-gray-200 rounded px-3 py-2 text-sm focus:outline-none focus:border-indigo-400" placeholder="100%, 500px...">
                        </div>
                        
                        <div>
                            <label for="quickEditHeight" class="block text-xs text-gray-600 mb-1">Alto</label>
                            <input type="text" id="quickEditHeight" class="w-full border border-gray-200 rounded px-3 py-2 text-sm focus:outline-none focus:border-indigo-400" placeholder="600px, 80%...">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 flex justify-end space-x-2">
                <button onclick="closeQuickEditModal()" class="px-3 py-1.5 border border-gray-200 rounded text-xs text-gray-600 hover:bg-gray-100">
                    Cancelar
                </button>
                <button onclick="saveQuickEdit()" class="px-3 py-1.5 bg-indigo-500 rounded text-xs text-white hover:bg-indigo-600">
                    Guardar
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
            
            // Mostrar el modal con animación
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.add('opacity-100');
                modal.querySelector('.transform').classList.add('scale-100');
                modal.querySelector('.transform').classList.remove('scale-95');
            }, 10);
        }
        
        function closeQuickEditModal() {
            const modal = document.getElementById('quickEditModal');
            const modalContent = modal.querySelector('.transform');
            
            // Animar el cierre
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                currentEditIndex = null;
            }, 150);
        }
        
        function saveQuickEdit() {
            if (currentEditIndex !== null) {
                // Obtener los valores
                const title = document.getElementById('quickEditTitle').value;
                const width = document.getElementById('quickEditWidth').value;
                const height = document.getElementById('quickEditHeight').value;
                
                // Llamar al método de Livewire para actualizar
                @this.$wire.updateEmbedQuick(currentEditIndex, title, width, height);
                
                // Cerrar el modal
                closeQuickEditModal();
            }
        }
        
        // Evento de copia
        function copyEmbedCode(index) {
            const embedCode = document.querySelector('pre code').innerText;
            navigator.clipboard.writeText(embedCode).then(function() {
                // Crear un elemento de notificación
                var notification = document.createElement('div');
                notification.className = 'fixed bottom-4 right-4 bg-gray-800 text-white px-3 py-2 rounded text-xs transform transition-all duration-300 translate-y-4 opacity-0';
                notification.innerHTML = '<span>Código copiado</span>';
                document.body.appendChild(notification);
                
                // Animar la notificación
                setTimeout(() => {
                    notification.classList.remove('translate-y-4', 'opacity-0');
                }, 10);
                
                // Eliminar la notificación
                setTimeout(function() {
                    notification.classList.add('translate-y-4', 'opacity-0');
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 2000);
            }).catch(function(err) {
                console.error('Error al copiar: ', err);
            });
        }
        
        // Detectar teclas para cerrar modal con Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && currentEditIndex !== null) {
                closeQuickEditModal();
            }
        });
    </script>
</div>
