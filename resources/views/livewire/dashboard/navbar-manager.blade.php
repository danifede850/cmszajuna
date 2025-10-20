<div class="container mx-auto p-6 space-y-8" 
     x-data="{
        init() {
            // Debug: Escuchar eventos de edición de páginas
            $wire.on('page-edit-started', (data) => {
                console.log('Página en edición:', data);
            });
            
            // Manejar el éxito de actualización
            $wire.on('page-updated-successfully', () => {
                // Cerrar todos los modales de edición abiertos
                document.querySelectorAll('[x-ref^=\"edit-page-\"]').forEach(modal => {
                    //if (modal._x_dataStack) {
                        modal._x_dataStack[0].show = false;
                    
                });
            });
        }
     }">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Panel de gestión -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Header con título -->
            <div class="flex justify-between items-center">
                <flux:heading size="xl">Gestor de Navegación</flux:heading>
                
                @if (session()->has('message'))
                    <flux:badge color="green">{{ session('message') }}</flux:badge>
                @endif
                
                @if (session()->has('error'))
                    <flux:badge color="red">{{ session('error') }}</flux:badge>
                @endif
            </div>
            
            <!-- Formulario para añadir nuevo elemento -->
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-6 space-y-4">
                <flux:heading size="lg">Añadir nuevo elemento</flux:heading>
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-3">
                    <div class="flex">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="ml-3 text-sm text-blue-800 dark:text-blue-200">
                            <strong>Nota:</strong> Los nuevos elementos se crean en estado <strong>borrador</strong> por defecto. Debes activarlos manualmente para que aparezcan publicados en el menú de navegación.
                        </p>
                    </div>
                </div>
                <form wire:submit.prevent="addNavItem" class="space-y-6">
                    <!-- Etiqueta -->
                    <div>
                        <flux:input 
                            label="Etiqueta *" 
                            placeholder="Ej: Inicio, Quiénes somos, etc." 
                            wire:model="newItemLabel" 
                            required
                        />
                        @error('newItemLabel') 
                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                        @enderror
                    </div>
                    
                    <!-- Módulo y Categoría -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Módulo</label>
                            <div class="space-y-2">
                                <label class="inline-flex items-center">
                                    <input type="radio" class="form-radio text-blue-600" wire:model="newItemElementType" value="section">
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Sección</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" class="form-radio text-green-600" wire:model="newItemElementType" value="element">
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Elemento</span>
                                </label>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Categoría</label>
                            <div class="space-y-2">
                                <label class="inline-flex items-center">
                                    <input type="radio" class="form-radio text-purple-600" wire:model="newItemCategory" value="title">
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Título</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" class="form-radio text-orange-600" wire:model="newItemCategory" value="button">
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Botón</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tipo de elemento y URL -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Tipo de elemento</label>
                        <div class="flex space-x-6 mb-4">
                            <label class="inline-flex items-center">
                                <input type="radio" class="form-radio text-blue-600" wire:model="newItemType" value="url">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">URL</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" class="form-radio text-green-600" wire:model="newItemType" value="page">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Crear Página</span>
                            </label>
                        </div>
                        
                        @if($newItemType === 'url')
                            <flux:input 
                                label="URL *" 
                                placeholder="Ej: /, /about, https://ejemplo.com" 
                                wire:model="newItemUrl" 
                            />
                            @error('newItemUrl') 
                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                            @enderror
                        @else
                            <div>
                                <flux:input 
                                    label="Slug de la página" 
                                    placeholder="Ej: servicios, contacto (sin /)" 
                                    wire:model="newItemSlug" 
                                />
                                <p class="text-xs text-gray-500 mt-1">
                                    La URL será: <span class="font-mono">/{slug}</span> 
                                    <span class="text-blue-600">
                                        {{ $newItemSlug ? '/'.$newItemSlug : '/'.Illuminate\Support\Str::slug($newItemLabel ?: 'pagina') }}
                                    </span>
                                </p>
                                @error('newItemSlug') 
                                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                                @enderror
                            </div>
                        @endif
                    </div>
                    
                    <!-- Opciones adicionales -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                        <div>
                            <flux:select 
                                label="Abrir en" 
                                wire:model="newItemTarget"
                            >
                                <option value="_self">Misma ventana</option>
                                <option value="_blank">Nueva ventana</option>
                            </flux:select>
                        </div>
                        
                        <div class="pt-6">
                            <div class="flex items-start space-x-2">
                                <flux:checkbox
                                    label="Mostrar icono de campana" 
                                    wire:model="newItemHasBell"
                                />
                                <div class="text-xs text-gray-500 dark:text-zinc-400 flex items-center mt-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    (Indica notificación)
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <flux:button type="submit" variant="primary">
                            {{ $newItemType === 'page' ? 'Añadir y crear página' : 'Añadir elemento' }}
                        </flux:button>
                    </div>
                </form>
            </div>
            
            <!-- Listado de elementos actuales -->
            
            
            <!-- Gestor de páginas -->
            
        </div>
        
        <!-- Vista previa del navbar -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-6 sticky top-6">
                <flux:heading size="lg">Vista previa</flux:heading>
                
                <div class="mt-4 border border-gray-200 dark:border-zinc-700 rounded-lg p-4">
                    <!-- Navbar horizontal -->
                    <div class="bg-[#04324d] py-3 px-4 rounded">
                        <div class="flex flex-wrap items-center">
                            @forelse ($navItems as $item)
                                @if ($item['active'])
                                    <a 
                                        href="javascript:void(0)" 
                                        class="mr-4 py-2 px-3 rounded hover:bg-[#0a4a7a] font-medium text-sm flex items-center transition-colors duration-200 text-white"
                                    >
                                        <span>{{ $item['name'] }}</span>
                                        @if ($item['notification'])
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-yellow-500 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        @endif
                                    </a>
                                @endif
                            @empty
                                <p class="text-gray-300 text-center py-2 w-full">
                                    Sin elementos para mostrar
                                </p>
                            @endforelse
                        </div>
                    </div>
                    
                    <!-- Separador horizontal entre vistas -->
                    <hr class="border-gray-600 my-6">
                    
                    <!-- Vista móvil colapsada -->
                    <div class="mt-6 pt-4">
                        <div class="text-base font-semibold text-gray-700 dark:text-zinc-300">Vista en móvil</div>
                        <div class="mt-2 bg-[#04324d] rounded overflow-hidden" x-data="{ isOpen: false }">
                            <!-- Encabezado móvil -->
                            <div class="flex items-center justify-between p-3">
                                <div class="flex items-center">
                                    <!-- Logo y nombre eliminados -->
                                </div>
                                <button 
                                    @click="isOpen = !isOpen" 
                                    class="p-1 rounded-md hover:bg-[#0a4a7a] transition-colors duration-200"
                                >
                                    <svg 
                                        xmlns="http://www.w3.org/2000/svg" 
                                        class="h-6 w-6 text-white" 
                                        fill="none" 
                                        viewBox="0 0 24 24" 
                                        stroke="currentColor"
                                    >
                                        <path 
                                            x-show="!isOpen"
                                            stroke-linecap="round" 
                                            stroke-linejoin="round" 
                                            stroke-width="2" 
                                            d="M4 6h16M4 12h16M4 18h16" 
                                        />
                                        <path 
                                            x-show="isOpen"
                                            stroke-linecap="round" 
                                            stroke-linejoin="round" 
                                            stroke-width="2" 
                                            d="M6 18L18 6M6 6l12 12" 
                                        />
                                    </svg>
                                </button>
                            </div>
                            
                            <!-- Separador horizontal -->
                            <hr class="border-gray-600">
                            
                            <!-- Menú móvil desplegable -->
                            <div 
                                x-show="isOpen" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform -translate-y-2"
                                x-transition:enter-end="opacity-100 transform translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 transform translate-y-0"
                                x-transition:leave-end="opacity-0 transform -translate-y-2"
                                class="py-2"
                            >
                                @forelse ($navItems as $item)
                                    @if ($item['active'])
                                        <a 
                                            href="javascript:void(0)" 
                                            class="block py-2 px-4 text-white hover:bg-[#0a4a7a] transition-colors duration-200 flex items-center"
                                        >
                                            <span>{{ $item['name'] }}</span>
                                            @if ($item['notification'])
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-yellow-500 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                                </svg>
                                            @endif
                                        </a>
                                    @endif
                                @empty
                                    <p class="text-gray-300 text-center py-2">
                                        Sin elementos para mostrar
                                    </p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <p class="text-sm text-gray-500 dark:text-zinc-400">
                        Esta es una vista previa simplificada. La apariencia real puede variar según el tema y las configuraciones de tu sitio.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-zinc-700">
                    <div class="flex justify-between items-center">
                        <flux:heading size="lg">Elementos del Menú</flux:heading>
                        <div class="flex items-center space-x-4 text-xs">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">Publicado</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-orange-400 rounded-full mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">Borrador</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
                        <thead class="bg-gray-50 dark:bg-zinc-800">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-1/6">
                                    Etiqueta
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-20">
                                    Módulo
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-20">
                                    Categoría
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-1/4">
                                    URL
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-16">
                                    Tipo
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-20">
                                    Objetivo
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-24">
                                    Estado
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-20">
                                    Campana
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-20">
                                    Principal
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider w-32">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-zinc-900 divide-y divide-gray-200 dark:divide-zinc-800">
                            @forelse ($navItems as $index => $item)
                                <tr class="{{ !$item['active'] ? 'bg-orange-50 dark:bg-orange-900/10 border-l-4 border-orange-400' : '' }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $item['name'] }}
                                        @if($item['notification'])
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-yellow-500 inline-block ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item['element_type'] === 'section')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                <svg class="-ml-0.5 mr-1.5 h-3 w-3 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                </svg>
                                                Sección
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                <svg class="-ml-0.5 mr-1.5 h-3 w-3 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-10 0a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2" />
                                                </svg>
                                                Elemento
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item['category'] === 'title')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                                                <svg class="-ml-0.5 mr-1.5 h-3 w-3 text-purple-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                                </svg>
                                                Título
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200">
                                                <svg class="-ml-0.5 mr-1.5 h-3 w-3 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.122 2.122" />
                                                </svg>
                                                Botón
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-zinc-400">
                                        <div class="min-w-0 max-w-sm">
                                            <p class="break-words text-blue-600 dark:text-blue-400 font-mono text-xs leading-relaxed" title="{{ $item['url'] }}">
                                                {{ $item['url'] }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-zinc-400">
                                        @if(isset($item['page_id']) && $item['page_id'])
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                <svg class="-ml-0.5 mr-1.5 h-3 w-3 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                Página
                                            </span>
                                        @elseif(str_starts_with($item['url'], 'http'))
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                <svg class="-ml-0.5 mr-1.5 h-3 w-3 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                                Enlace externo
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                                <svg class="-ml-0.5 mr-1.5 h-3 w-3 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101" />
                                                </svg>
                                                URL
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $item['target'] === '_self' ? 'Misma ventana' : 'Nueva ventana' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <button 
                                                wire:click="toggleActive('{{ $item['id'] }}')" 
                                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                                :class="{{ $item['active'] ? 'true' : 'false' }} ? 'bg-green-500' : 'bg-gray-200 dark:bg-zinc-700'"
                                            >
                                                <span class="sr-only">Toggle active state</span>
                                                <span 
                                                    aria-hidden="true" 
                                                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                                    :class="{{ $item['active'] ? 'true' : 'false' }} ? 'translate-x-5' : 'translate-x-0'"
                                                ></span>
                                            </button>
                                            <span class="ml-2 text-sm {{ $item['active'] ? 'text-green-600 dark:text-green-400' : 'text-orange-600 dark:text-orange-400' }}">
                                                {{ $item['active'] ? 'Publicado' : 'Borrador' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <button 
                                                wire:click="toggleBell('{{ $item['id'] }}')" 
                                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $item['notification'] ? 'bg-yellow-500' : 'bg-gray-200 dark:bg-zinc-700' }}"
                                            >
                                                <span class="sr-only">Toggle bell icon</span>
                                                <span 
                                                    aria-hidden="true" 
                                                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $item['notification'] ? 'translate-x-5' : 'translate-x-0' }}"
                                                ></span>
                                            </button>
                                            <span class="ml-2 text-sm text-gray-500 dark:text-zinc-400">
                                                {{ $item['notification'] ? 'Visible' : 'Oculta' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($item['can_be_homepage'])
                                            @if ($item['is_homepage'])
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
                                                    <svg class="-ml-0.5 mr-1.5 h-4 w-4 text-indigo-500 dark:text-indigo-300" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                                                    Principal
                                                </span>
                                            @else
                                                <button 
                                                    wire:click="setHomepage({{ $item['page_id'] }})" 
                                                    wire:loading.attr="disabled"
                                                    class="inline-flex items-center px-2.5 py-1 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-zinc-700 dark:text-zinc-200 dark:border-zinc-600 dark:hover:bg-zinc-600 disabled:opacity-50"
                                                    title="Establecer como página principal"
                                                >
                                                    <svg class="-ml-0.5 mr-1.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                                    Marcar Principal
                                                </button>
                                            @endif
                                        @else
                                            <span class="text-gray-400 dark:text-zinc-600 text-xs">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <div class="flex justify-end items-center space-x-2">
                                            <button 
                                                wire:click="moveItem('{{ $item['id'] }}', 'up')" 
                                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 {{ $index === 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                title="Mover arriba"
                                                {{ $index === 0 ? 'disabled' : '' }}
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                </svg>
                                            </button>
                                            
                                            <button 
                                                wire:click="moveItem('{{ $item['id'] }}', 'down')" 
                                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 {{ $index === count($navItems) - 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                title="Mover abajo"
                                                {{ $index === count($navItems) - 1 ? 'disabled' : '' }}
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                            
                                            @if(isset($item['page_id']) && $item['page_id'])
                                            <a 
                                                href="{{ route('dashboard.editor') }}"
                                                class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300"
                                                title="Editar contenido de la página"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            @endif
                                            
                                            <flux:modal.trigger name="edit-item-{{ $item['id'] }}">
                                                <button 
                                                    wire:click="editItem('{{ $item['id'] }}')" 
                                                    class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400 dark:hover:text-yellow-300"
                                                    title="Editar elemento del menú"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                            </flux:modal.trigger>
                                            
                                            <flux:modal.trigger name="delete-item-{{ $item['id'] }}">
                                                <button 
                                                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
                                                    title="Eliminar elemento del menú"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </flux:modal.trigger>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Modal de Edición -->
                                <flux:modal name="edit-item-{{ $item['id'] }}" class="md:max-w-lg">
                                    <div class="p-6 space-y-4">
                                        <flux:heading size="lg">Editar elemento</flux:heading>
                                        
                                        <form wire:submit.prevent="updateItem" class="space-y-6">
                                            <!-- Etiqueta -->
                                            <div>
                                                <flux:input 
                                                    label="Etiqueta" 
                                                    wire:model="editItemLabel" 
                                                    required
                                                />
                                                @error('editItemLabel') 
                                                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                                                @enderror
                                            </div>
                                            
                                            <!-- Módulo y Categoría -->
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Módulo</label>
                                                    <div class="space-y-2">
                                                        <label class="inline-flex items-center">
                                                            <input type="radio" class="form-radio text-blue-600" wire:model="editItemElementType" value="section">
                                                            <span class="ml-2 text-gray-700 dark:text-gray-300">Sección</span>
                                                        </label>
                                                        <label class="inline-flex items-center">
                                                            <input type="radio" class="form-radio text-green-600" wire:model="editItemElementType" value="element">
                                                            <span class="ml-2 text-gray-700 dark:text-gray-300">Elemento</span>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Categoría</label>
                                                    <div class="space-y-2">
                                                        <label class="inline-flex items-center">
                                                            <input type="radio" class="form-radio text-purple-600" wire:model="editItemCategory" value="title">
                                                            <span class="ml-2 text-gray-700 dark:text-gray-300">Título</span>
                                                        </label>
                                                        <label class="inline-flex items-center">
                                                            <input type="radio" class="form-radio text-orange-600" wire:model="editItemCategory" value="button">
                                                            <span class="ml-2 text-gray-700 dark:text-gray-300">Botón</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- URL -->
                                            <div>
                                                <flux:input 
                                                    label="URL" 
                                                    wire:model="editItemUrl" 
                                                    required
                                                />
                                                @error('editItemUrl') 
                                                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                                                @enderror
                                            </div>
                                            
                                            <!-- Opciones adicionales -->
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                                                <div>
                                                    <flux:select 
                                                        label="Abrir en" 
                                                        wire:model="editItemTarget"
                                                    >
                                                        <option value="_self">Misma ventana</option>
                                                        <option value="_blank">Nueva ventana</option>
                                                    </flux:select>
                                                </div>
                                                
                                                <div class="pt-6">
                                                    <div class="flex items-start space-x-2">
                                                        <flux:checkbox
                                                            label="Mostrar icono de campana" 
                                                            wire:model="editItemHasBell"
                                                        />
                                                        <div class="text-xs text-gray-500 dark:text-zinc-400 flex items-center mt-1">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                                            </svg>
                                                            (Indica notificación)
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="flex justify-end space-x-2">
                                                <flux:modal.close>
                                                    <flux:button 
                                                        wire:click="cancelEdit"
                                                        variant="ghost"
                                                    >
                                                        Cancelar
                                                    </flux:button>
                                                </flux:modal.close>
                                                
                                                <flux:modal.close>
                                                    <flux:button 
                                                        type="submit"
                                                        variant="primary"
                                                    >
                                                        Guardar cambios
                                                    </flux:button>
                                                </flux:modal.close>
                                            </div>
                                        </form>
                                    </div>
                                </flux:modal>
                                
                                <!-- Modal de Confirmación para Eliminar -->
                                <flux:modal name="delete-item-{{ $item['id'] }}" class="max-w-md">
                                    <div class="p-6 space-y-4">
                                        <flux:heading size="lg">Confirmar eliminación</flux:heading>
                                        <p class="text-gray-600 dark:text-zinc-300">
                                            ¿Estás seguro de que deseas eliminar el {{ $item['element_type'] === 'section' ? 'Sección' : 'Elemento' }} 
                                            "{{ $item['name'] }}" ({{ $item['category'] === 'title' ? 'Título' : 'Botón' }}) del menú de navegación?
                                        </p>
                                        
                                        <div class="flex justify-end space-x-2">
                                            <flux:modal.close>
                                                <flux:button
                                                    variant="ghost"
                                                >
                                                    Cancelar
                                                </flux:button>
                                            </flux:modal.close>
                                            
                                            <flux:modal.close>
                                                <flux:button
                                                    wire:click="deleteItem('{{ $item['id'] }}')"
                                                    variant="danger"
                                                >
                                                    Eliminar
                                                </flux:button>
                                            </flux:modal.close>
                                        </div>
                                    </div>
                                </flux:modal>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500 dark:text-zinc-400">
                                        No hay elementos en la navegación. ¡Añade uno!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-zinc-700 flex justify-between items-center">
                    <flux:heading size="lg">Gestor de Páginas</flux:heading>
                    <flux:button 
                        wire:click="togglePageManager" 
                        variant="{{ $showPageManager ? 'danger' : 'primary' }}"
                        size="sm"
                    >
                        {{ $showPageManager ? 'Ocultar páginas' : 'Mostrar páginas' }}
                    </flux:button>
                </div>
                
                @if($showPageManager)
                    <div class="p-6 space-y-6">
                        <!-- Formulario para crear nueva página -->
                        <div class="bg-gray-50 dark:bg-zinc-700 rounded-lg p-4 space-y-4">
                            <flux:heading size="md">Crear nueva página</flux:heading>
                            <form wire:submit.prevent="createPage" class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <flux:input 
                                            label="Nombre de la página" 
                                            placeholder="Ej: Acerca de nosotros" 
                                            wire:model="newPageName" 
                                            required
                                        />
                                        @error('newPageName') 
                                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                                        @enderror
                                    </div>
                                    
                                    <div>
                                        <flux:input 
                                            label="Slug (URL)" 
                                            placeholder="acerca-de-nosotros" 
                                            wire:model="newPageSlug"
                                        />
                                        <p class="text-xs text-gray-500 mt-1">
                                            URL será: <span class="font-mono text-blue-600">
                                                /{{ $newPageSlug ?: ($newPageName ? \Illuminate\Support\Str::slug($newPageName) : 'nueva-pagina') }}
                                            </span>
                                        </p>
                                        @error('newPageSlug') 
                                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <flux:checkbox
                                        label="Página principal" 
                                        wire:model="newPageIsHomepage"
                                    />
                                    <div class="ml-2 text-sm text-gray-500 dark:text-zinc-400">
                                        (Solo puede haber una página principal)
                                    </div>
                                </div>
                                
                                <div class="flex justify-end">
                                    <flux:button type="submit" variant="primary">
                                        Crear página
                                    </flux:button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Lista de páginas existentes -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
                                <thead class="bg-gray-50 dark:bg-zinc-800">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                                            Nombre
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                                            Slug
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                                            Estado
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-zinc-400 uppercase tracking-wider">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-zinc-900 divide-y divide-gray-200 dark:divide-zinc-800">
                                    @forelse ($pages as $page)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-zinc-100">
                                                        {{ $page['name'] }}
                                                    </div>
                                                    @if($page['is_homepage'])
                                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
                                                            <svg class="-ml-0.5 mr-1.5 h-3 w-3 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                                            </svg>
                                                            Principal
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-zinc-400">
                                                    /{{ $page['slug'] }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($page['is_homepage'])
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                        Página principal
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                                        Página estándar
                                                    </span>
                                                @endif
                                                
                                                <!-- Mostrar si está en el menú -->
                                                @php
                                                    $isInMenu = collect($navItems)->contains('page_id', $page['id']);
                                                @endphp
                                                
                                                @if($isInMenu)
                                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                        En menú
                                                    </span>
                                                @else
                                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                                        No en menú
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                                <div class="flex justify-end items-center space-x-2">
                                                    @php
                                                        $isInMenu = collect($navItems)->contains('page_id', $page['id']);
                                                    @endphp
                                                    
                                                    @if(!$isInMenu)
                                                        <button 
                                                            wire:click="addPageToMenu({{ $page['id'] }})" 
                                                            class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300"
                                                            title="Añadir página al menú de navegación"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                            </svg>
                                                        </button>
                                                    @endif
                                                    
                                                    @if(!$page['is_homepage'])
                                                        <button 
                                                            wire:click="setPageAsHomepage({{ $page['id'] }})" 
                                                            class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300"
                                                            title="Establecer como página principal"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                                            </svg>
                                                        </button>
                                                    @endif
                                                    
                                                    <button 
                                                        wire:click="duplicatePage({{ $page['id'] }})" 
                                                        class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                                        title="Duplicar página"
                                                    >
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                        </svg>
                                                    </button>
                                                    
                                                    <flux:modal.trigger name="edit-page-{{ $page['id'] }}">
                                                        <button 
                                                            wire:click="editPage({{ $page['id'] }})"
                                                            class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400 dark:hover:text-yellow-300"
                                                            title="Editar página"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </button>
                                                    </flux:modal.trigger>
                                                    
                                                    <flux:modal.trigger name="delete-page-{{ $page['id'] }}">
                                                        <button 
                                                            class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
                                                            title="Eliminar página"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </flux:modal.trigger>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                        <!-- Modal de Edición de Página -->
                                        <flux:modal name="edit-page-{{ $page['id'] }}" class="md:max-w-lg">
                                            <div class="p-6 space-y-4">
                                                <div class="flex items-center justify-between">
                                                    <flux:heading size="lg">Editar página</flux:heading>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                                        ID: {{ $page['id'] }}
                                                    </div>
                                                </div>
                                                
                                                @if (session()->has('error'))
                                                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded">
                                                        {{ session('error') }}
                                                    </div>
                                                @endif
                                                
                                                <form wire:submit.prevent="updatePage" class="space-y-4">
                                                    <div class="grid grid-cols-1 gap-4">
                                                        <div>
                                                            <flux:input 
                                                                label="Nombre de la página" 
                                                                wire:model.live="editPageName" 
                                                                required
                                                                placeholder="Ingrese el nombre de la página"
                                                            />
                                                            @error('editPageName') 
                                                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                                                            @enderror
                                                            <div class="text-xs text-gray-500 mt-1">
                                                                Valor actual: "{{ $editPageName }}"
                                                            </div>
                                                        </div>
                                                        
                                                        <div>
                                                            <flux:input 
                                                                label="Slug (URL)" 
                                                                wire:model.live="editPageSlug" 
                                                                required
                                                                placeholder="slug-de-la-pagina"
                                                            />
                                                            @error('editPageSlug') 
                                                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                                                            @enderror
                                                            <div class="text-xs text-gray-500 mt-1">
                                                                URL será: /{{ $editPageSlug }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="flex items-center">
                                                        <flux:checkbox
                                                            label="Página principal" 
                                                            wire:model="editPageIsHomepage"
                                                        />
                                                        <div class="ml-2 text-sm text-gray-500 dark:text-zinc-400">
                                                            (Solo puede haber una página principal)
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="flex justify-end space-x-2">
                                                        <flux:button 
                                                            wire:click="cancelEditPage"
                                                            variant="ghost"
                                                            x-on:click="$flux.modal('edit-page-{{ $page['id'] }}').close()"
                                                        >
                                                            Cancelar
                                                        </flux:button>
                                                        
                                                        <flux:button 
                                                            type="submit"
                                                            variant="primary"
                                                            wire:loading.attr="disabled"
                                                            wire:loading.class="opacity-50"
                                                            x-on:click="
                                                                $wire.updatePage().then(() => {
                                                                    $flux.modal('edit-page-{{ $page['id'] }}').close();
                                                                });
                                                            "
                                                        >
                                                            <span wire:loading.remove wire:target="updatePage">Guardar cambios</span>
                                                            <span wire:loading wire:target="updatePage" class="flex items-center">
                                                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                                </svg>
                                                                Guardando...
                                                            </span>
                                                        </flux:button>
                                                    </div>
                                                </form>
                                            </div>
                                        </flux:modal>
                                        
                                        <!-- Modal de Confirmación para Eliminar Página -->
                                        <flux:modal name="delete-page-{{ $page['id'] }}" class="max-w-md">
                                            <div class="p-6 space-y-4">
                                                <flux:heading size="lg">Confirmar eliminación</flux:heading>
                                                <p class="text-gray-600 dark:text-zinc-300">
                                                    ¿Estás seguro de que deseas eliminar la página "{{ $page['name'] }}"?
                                                    <br><br>
                                                    <strong>Esta acción no se puede deshacer.</strong> También se eliminarán automáticamente todos los enlaces del menú de navegación que apunten a esta página.
                                                </p>
                                                
                                                <div class="flex justify-end space-x-2">
                                                    <flux:modal.close>
                                                        <flux:button
                                                            variant="ghost"
                                                        >
                                                            Cancelar
                                                        </flux:button>
                                                    </flux:modal.close>
                                                    
                                                    <flux:modal.close>
                                                        <flux:button
                                                            wire:click="deletePage({{ $page['id'] }})"
                                                            variant="danger"
                                                        >
                                                            Eliminar página
                                                        </flux:button>
                                                    </flux:modal.close>
                                                </div>
                                            </div>
                                        </flux:modal>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-zinc-400">
                                                No hay páginas creadas. ¡Crea tu primera página!
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
</div>
