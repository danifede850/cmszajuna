<div class="w-full mx-auto bg-white shadow-lg rounded-lg p-6">
    @if($previewMode)
        <div class="relative max-w-6xl mx-auto">
            <!-- Botón para volver -->
            <button 
                wire:click="togglePreview" 
                class="mb-8 inline-flex items-center text-gray-700 hover:text-gray-900"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver al gestor
            </button>

            <!-- Vista previa del menú -->
            <div class="space-y-4 flex flex-col gap-4 items-center">
                @foreach ($menuItems as $item)
                    <a href="{{ $item['url'] ?? '#' }}" target="_blank" class="block {{ $item['width'] ?? 'w-full' }}">
                        <div class="relative flex items-center p-2 rounded-xl shadow-lg cursor-pointer transition-all duration-300"
                            style="background: {{ $item['background'] }};"
                            onmouseover="this.style.background='{{ $item['hoverColor'] }}'"
                            onmouseout="this.style.background='{{ $item['background'] }}'">
                            
                            <div class="absolute -left-6 top-1/2 transform -translate-y-1/2 w-14 h-14 flex items-center justify-center rounded-full shadow-lg"
                                style="background: {{ $item['iconBackground'] }};">
                                <i class="{{ $item['icon'] }} text-white text-xl"></i>
                            </div>

                            <span class="pl-12 font-bold text-lg text-white flex-grow">
                                {{ $item['name'] }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @else
        <h2 class="text-xl font-semibold mb-4 text-center">Gestión de Menú</h2>

        <!-- Botón de previsualización prominente -->
        <div class="flex justify-center mb-6">
            <button 
                type="button"
                wire:click="togglePreview"
                class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition flex items-center gap-2 shadow-md"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                Visualizar Menú Completo
            </button>
        </div>

        <form wire:submit.prevent="addItem" class="space-y-4">
            <div>
                <label class="block text-gray-700">Nombre del menú</label>
                <input type="text" wire:model="name" class="w-full border rounded p-2" placeholder="Ejemplo: Inicio">
            </div>

            <div>
                <label class="block text-gray-700">Ícono (FontAwesome)</label>
                <input type="text" wire:model="icon" class="w-full border rounded p-2" placeholder="Ejemplo: fas fa-home">
            </div>

            <div>
                <label class="block text-gray-700">Color de Fondo</label>
                <input type="color" wire:model="background" class="w-full h-10 border rounded">
            </div>

            <div>
                <label class="block text-gray-700">Color del Círculo del Ícono</label>
                <input type="color" wire:model="iconBackground" class="w-full h-10 border rounded">
            </div>

            <div>
                <label class="block text-gray-700">Color de Hover</label>
                <input type="color" wire:model="hoverColor" class="w-full h-10 border rounded">
            </div>

            <div>
                <label class="block text-gray-700">URL</label>
                <input type="text" wire:model="url" class="w-full border rounded p-2" placeholder="Ejemplo: https://ejemplo.com">
            </div>

            <div>
                <label class="block text-gray-700 mb-2">Ancho del Menú</label>
                <div class="flex gap-4">
                    <button type="button" wire:click="setMenuWidth('w-full')" 
                            class="flex-1 p-2 rounded {{ $menuWidth === 'w-full' ? 'bg-blue-500 text-white' : 'bg-gray-200' }}">
                        100%
                    </button>
                    <button type="button" wire:click="setMenuWidth('w-3/4')" 
                            class="flex-1 p-2 rounded {{ $menuWidth === 'w-3/4' ? 'bg-blue-500 text-white' : 'bg-gray-200' }}">
                        75%
                    </button>
                    <button type="button" wire:click="setMenuWidth('w-1/2')" 
                            class="flex-1 p-2 rounded {{ $menuWidth === 'w-1/2' ? 'bg-blue-500 text-white' : 'bg-gray-200' }}">
                        50%
                    </button>
                    <button type="button" wire:click="setMenuWidth('w-1/4')" 
                            class="flex-1 p-2 rounded {{ $menuWidth === 'w-1/4' ? 'bg-blue-500 text-white' : 'bg-gray-200' }}">
                        25%
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-700">
                {{ $editingIndex !== null ? 'Actualizar' : 'Agregar' }}
            </button>
        </form>

        <!-- 🔥 Vista previa en tiempo real -->
        <div class="mt-6 p-4">
            <h3 class="text-lg font-semibold mb-2 text-center">Vista previa</h3>
            <div class="{{ $menuWidth }} mx-auto">
                <div class="relative flex items-center p-2 rounded-lg shadow-lg"
                     style="background: {{ $background ?? '#cccccc' }};"
                     onmouseover="this.style.background='{{ $hoverColor ?? '#ffffff' }}'"
                     onmouseout="this.style.background='{{ $background ?? '#cccccc' }}'">
                    
                    <div class="absolute -left-6 top-1/2 transform -translate-y-1/2 w-14 h-14 flex items-center justify-center rounded-full shadow-lg"
                         style="background: {{ $iconBackground ?? '#666666' }};">
                        <i class="{{ $icon ?? 'fas fa-question' }} text-white text-xl"></i>
                    </div>

                    <span class="pl-12 font-bold text-lg text-white flex-grow">
                        {{ $name ?? 'Ejemplo' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Lista de elementos agregados -->
        <ul class="mt-6 space-y-4 p-4 flex flex-col gap-2">
            @foreach ($menuItems as $index => $item)
                <div class="{{ $item['width'] ?? 'w-full' }} mx-auto">
                    <a href="{{ $item['url'] ?? '#' }}" target="_blank" class="block">
                        <li class="relative flex items-center p-2 rounded-xl shadow-lg cursor-pointer transition-all duration-300"
                            style="background: {{ $item['background'] }};"
                            onmouseover="this.style.background='{{ $item['hoverColor'] }}'"
                            onmouseout="this.style.background='{{ $item['background'] }}'">
                            
                            <div class="absolute -left-6 top-1/2 transform -translate-y-1/2 w-14 h-14 flex items-center justify-center rounded-full shadow-lg"
                                 style="background: {{ $item['iconBackground'] }};">
                                <i class="{{ $item['icon'] }} text-white text-xl"></i>
                            </div>

                            <span class="pl-12 font-bold text-lg text-white flex-grow">
                                {{ $item['name'] }}
                            </span>

                            <div class="ml-auto flex space-x-2">
                                <button type="button" wire:click.prevent="editItem({{ $index }})"
                                        class="text-yellow-500 bg-yellow-100 p-1 rounded-full hover:bg-yellow-500 hover:text-white transition-all">
                                    ✏️
                                </button>

                                <button type="button" wire:click.prevent="deleteItem({{ $index }})"
                                        class="text-red-500 bg-red-100 p-1 rounded-full hover:bg-red-500 hover:text-white transition-all">
                                    🗑️
                                </button>
                            </div>
                        </li>
                    </a>
                </div>
            @endforeach
        </ul>
    @endif
</div>
