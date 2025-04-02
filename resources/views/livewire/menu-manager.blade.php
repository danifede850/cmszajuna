<div class="w-full mx-auto bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8">
    @if($previewMode)
        <div class="relative max-w-5xl mx-auto">
            <button 
                wire:click="togglePreview" 
                class="mb-8 inline-flex items-center text-indigo-600 hover:text-indigo-800 transition-colors"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver al editor
            </button>

            <div class="space-y-4">
                @foreach ($menuItems as $item)
                    <a href="{{ $item['url'] ?? '#' }}" target="_blank" class="block {{ $item['width'] ?? 'w-full' }}">
                        <div class="relative flex items-center p-4 rounded-2xl cursor-pointer transition-all duration-300 hover:scale-[1.02]"
                            style="background: {{ $item['background'] }};"
                            onmouseover="this.style.background='{{ $item['hoverColor'] }}'"
                            onmouseout="this.style.background='{{ $item['background'] }}'">
                            
                            <div class="absolute -left-6 top-1/2 transform -translate-y-1/2 w-12 h-12 flex items-center justify-center rounded-xl shadow-lg"
                                style="background: {{ $item['iconBackground'] }};">
                                <i class="{{ $item['icon'] }} text-white text-lg"></i>
                            </div>

                            <span class="pl-10 font-semibold text-lg text-white">
                                {{ $item['name'] }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @else
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Gestión de Menú</h2>
                <p class="text-gray-600">Personaliza y organiza los elementos de tu menú</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                <button 
                    type="button"
                    wire:click="togglePreview"
                    class="w-full bg-indigo-50 text-indigo-600 px-6 py-3 rounded-xl hover:bg-indigo-100 transition-colors flex items-center justify-center gap-3"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Visualizar Menú
                </button>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <form wire:submit.prevent="addItem" class="space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Nombre del menú</label>
                            <input type="text" wire:model="name" class="w-full border border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="Ejemplo: Inicio">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Ícono (FontAwesome)</label>
                            <input type="text" wire:model="icon" class="w-full border border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="fas fa-home">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Color de Fondo</label>
                            <input type="color" wire:model="background" class="w-full h-12 border border-gray-200 rounded-xl">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Color del Ícono</label>
                            <input type="color" wire:model="iconBackground" class="w-full h-12 border border-gray-200 rounded-xl">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Color de Hover</label>
                            <input type="color" wire:model="hoverColor" class="w-full h-12 border border-gray-200 rounded-xl">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">URL</label>
                            <input type="text" wire:model="url" class="w-full border border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="https://ejemplo.com">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Ancho del Menú</label>
                        <div class="flex gap-3">
                            <button type="button" wire:click="setMenuWidth('w-full')" 
                                    class="flex-1 p-3 rounded-xl {{ $menuWidth === 'w-full' ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-700 hover:bg-gray-100' }} transition-colors">
                                100%
                            </button>
                            <button type="button" wire:click="setMenuWidth('w-3/4')" 
                                    class="flex-1 p-3 rounded-xl {{ $menuWidth === 'w-3/4' ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-700 hover:bg-gray-100' }} transition-colors">
                                75%
                            </button>
                            <button type="button" wire:click="setMenuWidth('w-1/2')" 
                                    class="flex-1 p-3 rounded-xl {{ $menuWidth === 'w-1/2' ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-700 hover:bg-gray-100' }} transition-colors">
                                50%
                            </button>
                            <button type="button" wire:click="setMenuWidth('w-1/4')" 
                                    class="flex-1 p-3 rounded-xl {{ $menuWidth === 'w-1/4' ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-700 hover:bg-gray-100' }} transition-colors">
                                25%
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl hover:bg-indigo-700 transition-colors font-medium">
                        {{ $editingIndex !== null ? 'Actualizar Elemento' : 'Agregar al Menú' }}
                    </button>
                </form>
            </div>

            <div class="mt-8 bg-white rounded-2xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Vista previa</h3>
                <div class="{{ $menuWidth }} mx-auto">
                    <div class="relative flex items-center p-4 rounded-2xl transition-all duration-300 hover:scale-[1.02]"
                         style="background: {{ $background ?? '#f3f4f6' }};"
                         onmouseover="this.style.background='{{ $hoverColor ?? '#e5e7eb' }}'"
                         onmouseout="this.style.background='{{ $background ?? '#f3f4f6' }}'">
                        
                        <div class="absolute -left-6 top-1/2 transform -translate-y-1/2 w-12 h-12 flex items-center justify-center rounded-xl shadow-lg"
                             style="background: {{ $iconBackground ?? '#9ca3af' }};">
                            <i class="{{ $icon ?? 'fas fa-question' }} text-white text-lg"></i>
                        </div>

                        <span class="pl-10 font-semibold text-lg text-gray-700">
                            {{ $name ?? 'Ejemplo de Menú' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-white rounded-2xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Elementos del Menú</h3>
                <ul class="space-y-4">
                    @foreach ($menuItems as $index => $item)
                        <div class="{{ $item['width'] ?? 'w-full' }} mx-auto">
                            <a href="{{ $item['url'] ?? '#' }}" target="_blank" class="block">
                                <li class="relative flex items-center p-4 rounded-2xl cursor-pointer transition-all duration-300 hover:scale-[1.02]"
                                    style="background: {{ $item['background'] }};"
                                    onmouseover="this.style.background='{{ $item['hoverColor'] }}'"
                                    onmouseout="this.style.background='{{ $item['background'] }}'">
                                    
                                    <div class="absolute -left-6 top-1/2 transform -translate-y-1/2 w-12 h-12 flex items-center justify-center rounded-full shadow-lg"
                                         style="background: {{ $item['iconBackground'] }};">
                                        <i class="{{ $item['icon'] }} text-white text-lg"></i>
                                    </div>

                                    <span class="pl-10 font-semibold text-lg text-white flex-grow">
                                        {{ $item['name'] }}
                                    </span>

                                    <div class="ml-auto flex space-x-3">
                                        <button type="button" wire:click.prevent="editItem({{ $index }})"
                                                class="text-indigo-600 hover:text-indigo-800 p-2 rounded-lg hover:bg-indigo-50 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <button type="button" wire:click.prevent="deleteItem({{ $index }})"
                                                class="text-red-600 hover:text-red-800 p-2 rounded-lg hover:bg-red-50 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </li>
                            </a>
                        </div>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
