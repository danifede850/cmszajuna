<div class="bg-gradient-to-br from-purple-50 to-blue-50 dark:from-zinc-900 dark:to-zinc-800 min-h-screen p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header principal -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-purple-800 dark:text-purple-300">Gestor de Navegación</h1>
            <p class="mt-2 text-zinc-600 dark:text-zinc-400">Administra los elementos del menú de navegación principal</p>
        </div>

        <!-- Contenedor principal con efecto glassmorphism -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Panel izquierdo: Formulario para añadir nuevo elemento -->
            <div class="lg:col-span-2 space-y-6">
                <div class="backdrop-blur-md bg-white/80 dark:bg-zinc-800/80 rounded-xl shadow-lg border border-white/20 dark:border-zinc-700/50 p-6">
                    <h2 class="text-xl font-bold text-purple-700 dark:text-purple-300 mb-4">Añadir elemento de navegación</h2>
                    
                    <form wire:submit.prevent="addNavItem" class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Etiqueta</label>
                                <input
                                    type="text"
                                    placeholder="Ej: Inicio, Quiénes somos, etc."
                                    wire:model="newItemLabel"
                                    required
                                    class="w-full px-4 py-3 rounded-lg bg-white/50 dark:bg-zinc-700/50 border border-zinc-200 dark:border-zinc-600 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                />
                                @error('newItemLabel')
                                    <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">URL</label>
                                <input
                                    type="text"
                                    placeholder="Ej: /, /about, https://ejemplo.com"
                                    wire:model="newItemUrl"
                                    required
                                    class="w-full px-4 py-3 rounded-lg bg-white/50 dark:bg-zinc-700/50 border border-zinc-200 dark:border-zinc-600 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                />
                                @error('newItemUrl')
                                    <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Abrir en</label>
                                <select
                                    wire:model="newItemTarget"
                                    class="w-full px-4 py-3 rounded-lg bg-white/50 dark:bg-zinc-700/50 border border-zinc-200 dark:border-zinc-600 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                >
                                    <option value="_self">Misma ventana</option>
                                    <option value="_blank">Nueva ventana</option>
                                </select>
                            </div>
                            
                            <div class="flex items-center h-full pt-6">
                                <label class="flex items-center cursor-pointer">
                                    <input 
                                        type="checkbox" 
                                        wire:model="newItemHasBell"
                                        class="sr-only"
                                    />
                                    <div class="relative w-10 h-5 bg-zinc-200 dark:bg-zinc-700 rounded-full">
                                        <div class="dot absolute left-0.5 top-0.5 bg-white w-4 h-4 rounded-full transition-transform duration-300 ease-in-out"
                                            :class="{ 'transform translate-x-5': newItemHasBell }"></div>
                                    </div>
                                    <span class="ml-3 text-sm text-zinc-700 dark:text-zinc-300">Mostrar icono de campana</span>
                                </label>
                                <div class="ml-2 text-amber-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button 
                                type="submit" 
                                class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-indigo-700 focus:ring-4 focus:ring-purple-300 dark:focus:ring-purple-800 transition duration-300 ease-in-out transform hover:scale-[1.02]"
                            >
                                Añadir elemento
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Panel de mensajes -->
                @if (session()->has('message') || session()->has('error'))
                <div class="backdrop-blur-md bg-white/80 dark:bg-zinc-800/80 rounded-xl shadow-lg border border-white/20 dark:border-zinc-700/50 p-4">
                    @if (session()->has('message'))
                        <div class="flex items-center p-3 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('message') }}</span>
                        </div>
                    @endif
                    
                    @if (session()->has('error'))
                        <div class="flex items-center p-3 bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                </div>
                @endif
                
                <!-- Listado de elementos actuales -->
                <div class="backdrop-blur-md bg-white/80 dark:bg-zinc-800/80 rounded-xl shadow-lg border border-white/20 dark:border-zinc-700/50 overflow-hidden">
                    <div class="p-5 border-b border-zinc-200 dark:border-zinc-700">
                        <h2 class="text-xl font-bold text-purple-700 dark:text-purple-300">Elementos de navegación</h2>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                            <thead class="bg-zinc-50/70 dark:bg-zinc-700/30">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                        Etiqueta
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                        URL
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                        Objetivo
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                        Estado
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                        Campana
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white/50 dark:bg-zinc-800/50 divide-y divide-zinc-200 dark:divide-zinc-700">
                                @forelse ($navItems as $index => $item)
                                    <tr class="hover:bg-purple-50/50 dark:hover:bg-purple-900/10 transition-colors duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-zinc-900 dark:text-zinc-100">
                                            {{ $item['label'] }}
                                            @if(isset($item['has_bell']) && $item['has_bell'])
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-500 inline-block ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                                </svg>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                            {{ $item['url'] }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                            {{ $item['target'] === '_self' ? 'Misma ventana' : 'Nueva ventana' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <button 
                                                    wire:click="toggleActive('{{ $item['id'] }}')" 
                                                    class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-300 ease-in-out focus:outline-none"
                                                    :class="{{ $item['active'] ? 'true' : 'false' }} ? 'bg-emerald-500' : 'bg-zinc-200 dark:bg-zinc-700'"
                                                >
                                                    <span class="sr-only">Toggle active state</span>
                                                    <span 
                                                        aria-hidden="true" 
                                                        class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-300 ease-in-out"
                                                        :class="{{ $item['active'] ? 'true' : 'false' }} ? 'translate-x-5' : 'translate-x-0'"
                                                    ></span>
                                                </button>
                                                <span class="ml-2 text-sm text-zinc-500 dark:text-zinc-400">
                                                    {{ $item['active'] ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <button 
                                                    wire:click="toggleBell('{{ $item['id'] }}')" 
                                                    class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-300 ease-in-out focus:outline-none"
                                                    :class="{{ isset($item['has_bell']) && $item['has_bell'] ? 'true' : 'false' }} ? 'bg-amber-500' : 'bg-zinc-200 dark:bg-zinc-700'"
                                                >
                                                    <span class="sr-only">Toggle bell icon</span>
                                                    <span 
                                                        aria-hidden="true" 
                                                        class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-300 ease-in-out"
                                                        :class="{{ isset($item['has_bell']) && $item['has_bell'] ? 'true' : 'false' }} ? 'translate-x-5' : 'translate-x-0'"
                                                    ></span>
                                                </button>
                                                <span class="ml-2 text-sm text-zinc-500 dark:text-zinc-400">
                                                    {{ isset($item['has_bell']) && $item['has_bell'] ? 'Visible' : 'Oculta' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <div class="flex justify-end items-center space-x-2">
                                                <button 
                                                    wire:click="moveItem('{{ $item['id'] }}', 'up')" 
                                                    class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 p-1 rounded-full hover:bg-indigo-100 dark:hover:bg-indigo-900/30 transition-colors {{ $index === 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    {{ $index === 0 ? 'disabled' : '' }}
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                    </svg>
                                                </button>
                                                
                                                <button 
                                                    wire:click="moveItem('{{ $item['id'] }}', 'down')" 
                                                    class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 p-1 rounded-full hover:bg-indigo-100 dark:hover:bg-indigo-900/30 transition-colors {{ $index === count($navItems) - 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    {{ $index === count($navItems) - 1 ? 'disabled' : '' }}
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </button>
                                                
                                                <button 
                                                    wire:click="editItem('{{ $item['id'] }}')" 
                                                    class="text-amber-600 hover:text-amber-800 dark:text-amber-400 dark:hover:text-amber-300 p-1 rounded-full hover:bg-amber-100 dark:hover:bg-amber-900/30 transition-colors"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                                
                                                <button 
                                                    onclick="confirm('¿Estás seguro de que deseas eliminar este elemento?') || event.stopImmediatePropagation()" 
                                                    wire:click="deleteItem('{{ $item['id'] }}')" 
                                                    class="text-rose-600 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300 p-1 rounded-full hover:bg-rose-100 dark:hover:bg-rose-900/30 transition-colors"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-zinc-500 dark:text-zinc-400">
                                            <div class="flex flex-col items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-zinc-400 dark:text-zinc-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                                <p>No hay elementos en la navegación.</p>
                                                <p class="mt-1 text-sm text-zinc-400 dark:text-zinc-500">Usa el formulario superior para añadir tu primer elemento.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Panel derecho: Vista previa -->
            <div class="lg:col-span-1">
                <div class="backdrop-blur-md bg-white/80 dark:bg-zinc-800/80 rounded-xl shadow-lg border border-white/20 dark:border-zinc-700/50 p-6 sticky top-6">
                    <h2 class="text-xl font-bold text-purple-700 dark:text-purple-300 mb-4">Vista previa</h2>
                    
                    <!-- Navegación horizontal -->
                    <div class="backdrop-blur-sm bg-white/40 dark:bg-zinc-900/40 rounded-lg p-3 shadow-sm border border-white/10 dark:border-zinc-800/50">
                        <div class="flex flex-wrap items-center space-x-1">
                            @forelse ($navItems as $item)
                                @if ($item['active'])
                                    <a 
                                        href="javascript:void(0)" 
                                        class="py-2 px-3 rounded-lg text-sm font-medium transition-all duration-200 ease-in-out hover:bg-purple-100 dark:hover:bg-purple-900/20 text-purple-800 dark:text-purple-300 hover:shadow-sm flex items-center"
                                    >
                                        <span>{{ $item['label'] }}</span>
                                        @if ($item['target'] === '_blank')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1 text-zinc-400 dark:text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                        @endif
                                        @if (isset($item['has_bell']) && $item['has_bell'])
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-500 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        @endif
                                    </a>
                                @endif
                            @empty
                                <div class="py-3 px-4 text-center w-full text-zinc-400 dark:text-zinc-500 text-sm">
                                    Sin elementos para mostrar
                                </div>
                            @endforelse
                        </div>
                    </div>
                    
                    <!-- Vista móvil -->
                    <div class="mt-6">
                        <h3 class="text-sm font-semibold text-zinc-600 dark:text-zinc-400 mb-2">Vista en móvil</h3>
                        <div class="backdrop-blur-sm bg-white/40 dark:bg-zinc-900/40 rounded-lg p-2 shadow-sm border border-white/10 dark:border-zinc-800/50">
                            <button class="w-full flex items-center justify-between py-2 px-3 text-zinc-700 dark:text-zinc-300 hover:bg-purple-100/50 dark:hover:bg-purple-900/10 rounded-lg transition-colors duration-200">
                                <span class="font-medium">Menú</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-zinc-200 dark:border-zinc-700/50">
                        <div class="text-xs text-zinc-500 dark:text-zinc-400">
                            <p>Vista previa simplificada. La apariencia real puede variar según el tema y las configuraciones de tu sitio.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
