<div class="container mx-auto p-6 space-y-8">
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
                <form wire:submit.prevent="addNavItem" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:input 
                                label="Etiqueta" 
                                placeholder="Ej: Inicio, Quiénes somos, etc." 
                                wire:model="newItemLabel" 
                                required
                            />
                            @error('newItemLabel') 
                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                            @enderror
                        </div>
                        
                        <div>
                            <flux:input 
                                label="URL" 
                                placeholder="Ej: /, /about, https://ejemplo.com" 
                                wire:model="newItemUrl" 
                                required
                            />
                            @error('newItemUrl') 
                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <flux:select 
                            label="Abrir en" 
                            wire:model="newItemTarget"
                        >
                            <option value="_self">Misma ventana</option>
                            <option value="_blank">Nueva ventana</option>
                        </flux:select>
                    </div>
                    
                    <div class="flex justify-end">
                        <flux:button type="submit" variant="primary">
                            Añadir elemento
                        </flux:button>
                    </div>
                </form>
            </div>
            
            <!-- Listado de elementos actuales -->
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <flux:heading size="lg">Elementos actuales</flux:heading>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Etiqueta
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    URL
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Objetivo
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Estado
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-800">
                            @forelse ($navItems as $index => $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $item['label'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $item['url'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $item['target'] === '_self' ? 'Misma ventana' : 'Nueva ventana' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <button 
                                                wire:click="toggleActive('{{ $item['id'] }}')" 
                                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                                :class="{{ $item['active'] ? 'true' : 'false' }} ? 'bg-green-500' : 'bg-gray-200 dark:bg-gray-700'"
                                            >
                                                <span class="sr-only">Toggle active state</span>
                                                <span 
                                                    aria-hidden="true" 
                                                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                                    :class="{{ $item['active'] ? 'true' : 'false' }} ? 'translate-x-5' : 'translate-x-0'"
                                                ></span>
                                            </button>
                                            <span class="ml-2 text-sm text-gray-500 dark:text-gray-400">
                                                {{ $item['active'] ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <div class="flex justify-end items-center space-x-2">
                                            <button 
                                                wire:click="moveItem('{{ $item['id'] }}', 'up')" 
                                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 {{ $index === 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                {{ $index === 0 ? 'disabled' : '' }}
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                </svg>
                                            </button>
                                            
                                            <button 
                                                wire:click="moveItem('{{ $item['id'] }}', 'down')" 
                                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 {{ $index === count($navItems) - 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                {{ $index === count($navItems) - 1 ? 'disabled' : '' }}
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                            
                                            <flux:modal.trigger name="edit-item-{{ $item['id'] }}">
                                                <button 
                                                    wire:click="editItem('{{ $item['id'] }}')" 
                                                    class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400 dark:hover:text-yellow-300"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                            </flux:modal.trigger>
                                            
                                            <flux:modal.trigger name="delete-item-{{ $item['id'] }}">
                                                <button class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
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
                                        
                                        <form wire:submit.prevent="updateItem" class="space-y-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                                            </div>
                                            
                                            <div>
                                                <flux:select 
                                                    label="Abrir en" 
                                                    wire:model="editItemTarget"
                                                >
                                                    <option value="_self">Misma ventana</option>
                                                    <option value="_blank">Nueva ventana</option>
                                                </flux:select>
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
                                        <p class="text-gray-600 dark:text-gray-300">¿Estás seguro de que deseas eliminar el elemento "{{ $item['label'] }}"?</p>
                                        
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
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                        No hay elementos en la navegación. ¡Añade uno!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Vista previa del navbar -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-6 sticky top-6">
                <flux:heading size="lg">Vista previa</flux:heading>
                
                <div class="mt-4 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <div class="space-y-2">
                        @forelse ($navItems as $item)
                            @if ($item['active'])
                                <a 
                                    href="javascript:void(0)" 
                                    class="block px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 font-medium"
                                >
                                    {{ $item['label'] }}
                                    @if ($item['target'] === '_blank')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    @endif
                                </a>
                            @endif
                        @empty
                            <p class="text-gray-500 dark:text-gray-400 text-center py-2">
                                Sin elementos para mostrar
                            </p>
                        @endforelse
                    </div>
                </div>
                
                <div class="mt-6">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Esta es una vista previa simplificada. La apariencia real puede variar según el tema y las configuraciones de tu sitio.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
