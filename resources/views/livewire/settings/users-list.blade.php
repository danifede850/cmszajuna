<div>
    <!-- Debug info -->
    <div class="fixed top-0 right-0 bg-yellow-100 p-2 text-xs z-50">
        showDeleteModal: {{ $showDeleteModal ? 'true' : 'false' }}<br>
        userToDelete: {{ $userToDelete ? $userToDelete->name : 'null' }}
    </div>

    <!-- Alertas/Mensajes -->
    @if($message)
        <div class="mb-4 p-4 rounded-lg {{ $messageType === 'success' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200' }}">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    @if($messageType === 'success')
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    @else
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                    @endif
                    {{ $message }}
                </div>
                <button wire:click="$set('message', '')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <div class="bg-gray-50 p-6 rounded-lg shadow mb-8" id="user-form">
        <h3 class="text-lg font-semibold mb-4 {{ $isEditing ? 'text-blue-600' : 'text-gray-700' }}">
            {{ $isEditing ? 'Editar Usuario' : 'Crear Nuevo Usuario' }}
        </h3>
        <form wire:submit.prevent="{{ $isEditing ? 'updateUser' : 'createUser' }}" class="space-y-4">
            <!-- Información Básica -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Nombre</label>
                    <input type="text" wire:model.defer="name" placeholder="Nombre completo" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:ring-blue-200">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Correo electrónico</label>
                    <input type="email" wire:model.defer="email" placeholder="usuario@ejemplo.com" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:ring-blue-200">
                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Documento de Identidad -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Tipo de Documento</label>
                    <select wire:model.defer="document_type" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:ring-blue-200">
                        <option value="">Seleccionar tipo</option>
                        <option value="cedula">Cédula de Ciudadanía</option>
                        <option value="cedula_extranjeria">Cédula de Extranjería</option>
                        <option value="pasaporte">Pasaporte</option>
                        <option value="tarjeta_identidad">Tarjeta de Identidad</option>
                    </select>
                    @error('document_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Número de Documento</label>
                    <input type="text" wire:model.defer="document_number" name="document_number" placeholder="Número de documento" inputmode="numeric" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:ring-blue-200">
                    @error('document_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Teléfono y Seguridad -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Teléfono</label>
                    <input type="tel" wire:model.defer="phone" placeholder="+57 300 123 4567" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:ring-blue-200">
                    @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Contraseña</label>
                    <input type="password" wire:model.defer="password" placeholder="{{ $isEditing ? 'Dejar vacío para no cambiar' : 'Contraseña segura' }}" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:ring-blue-200">
                    @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Rol</label>
                    <select wire:model.defer="selectedRole" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:ring-blue-200">
                        <option value="">Seleccionar rol</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                    @error('selectedRole') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            <!-- Botones de acción -->
            <div class="flex gap-2 mt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                    {{ $isEditing ? 'Actualizar' : 'Crear' }} usuario
                </button>
                @if($isEditing)
                    <button type="button" wire:click="resetForm" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Cancelar</button>
                @endif
            </div>
        </form>
    </div>

    <!-- Filtros y búsqueda -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="flex-1">
                <div class="relative">
                    <input type="text" wire:model.live="search" placeholder="Buscar por nombre o email..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring focus:ring-blue-200">
                    <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <select wire:model.live="perPage" class="border border-gray-300 rounded px-3 py-2">
                    <option value="5">5 por página</option>
                    <option value="10">10 por página</option>
                    <option value="25">25 por página</option>
                    <option value="50">50 por página</option>
                </select>
                <span class="text-sm text-gray-600">
                    {{ $users->total() }} usuarios encontrados
                </span>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4 border-b text-left">Nombre</th>
                    <th class="py-2 px-4 border-b text-left">Correo</th>
                    <th class="py-2 px-4 border-b text-left">Documento</th>
                    <th class="py-2 px-4 border-b text-left">Teléfono</th>
                    <th class="py-2 px-4 border-b text-left">Rol</th>
                    <th class="py-2 px-4 border-b text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                        <td class="py-2 px-4 border-b">{{ $user->name }}</td>
                        <td class="py-2 px-4 border-b">{{ $user->email }}</td>
                        <td class="py-2 px-4 border-b">
                            @if($user->document_type && $user->document_number)
                                <div class="text-xs">
                                    <span class="font-medium">{{ $user->formatted_document_type }}</span><br>
                                    <span class="text-gray-600">{{ $user->document_number }}</span>
                                </div>
                            @else
                                <span class="text-gray-500 text-xs">No especificado</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 border-b">
                            @if($user->phone)
                                <span class="text-sm">{{ $user->phone }}</span>
                            @else
                                <span class="text-gray-500 text-xs">No especificado</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 border-b">
                            @if($user->roles->first())
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">{{ ucfirst($user->roles->first()->name) }}</span>
                            @else
                                <span class="text-gray-500 text-xs">Sin rol</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 border-b">
                            <button wire:click="editUser({{ $user->id }})" class="inline-flex items-center text-blue-600 hover:text-blue-800 mr-2">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 11l6 6M3 21h6l11-11a2.828 2.828 0 00-4-4L5 17v4z" /></svg>
                                Editar
                            </button>
                            <button wire:click="confirmDelete({{ $user->id }})" 
                                    class="inline-flex items-center text-red-600 hover:text-red-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Eliminar
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-500">
                            No se encontraron usuarios
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    @if($users->hasPages())
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @endif

    <!-- Modal de confirmación de eliminación -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-40" 
             wire:click.self="cancelDelete">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white"
                 wire:click.stop>
                <div class="mt-3 text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Confirmar eliminación</h3>
                    <div class="mt-2 px-7 py-3">
                        <p class="text-sm text-gray-500">
                            ¿Estás seguro de que quieres eliminar al usuario <strong>{{ $userToDelete ? $userToDelete->name : 'Usuario desconocido' }}</strong>?
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            Esta acción no se puede deshacer.
                        </p>
                    </div>
                    <div class="flex justify-center gap-3 px-4 py-3">
                        <button type="button"
                                wire:click="deleteUserConfirmed" 
                                wire:loading.attr="disabled"
                                wire:target="deleteUserConfirmed"
                                onclick="console.log('Botón eliminar clickeado')"
                                class="px-6 py-2 bg-red-500 text-white text-sm font-medium rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300 disabled:opacity-50">
                            <span wire:loading.remove wire:target="deleteUserConfirmed">Sí, Eliminar</span>
                            <span wire:loading wire:target="deleteUserConfirmed">Eliminando...</span>
                        </button>
                        <button type="button"
                                wire:click="cancelDelete" 
                                wire:loading.attr="disabled"
                                wire:target="deleteUserConfirmed"
                                class="px-6 py-2 bg-gray-500 text-white text-sm font-medium rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300 disabled:opacity-50">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif 

    <script>
        // Función para hacer campos numéricos
        function makeNumericOnly(selector) {
            const inputs = document.querySelectorAll(selector);
            inputs.forEach(input => {
                // Prevenir teclas no numéricas
                input.addEventListener('keypress', function(e) {
                    if (e.charCode < 48 || e.charCode > 57) {
                        e.preventDefault();
                    }
                });
                
                // Limpiar cualquier carácter no numérico al escribir
                input.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });
                
                // Prevenir pegar texto no numérico
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                    const numericOnly = pastedText.replace(/[^0-9]/g, '');
                    this.value = numericOnly;
                });
            });
        }

        // Función para campos de teléfono (permite números, espacios, guiones, paréntesis y +)
        function makePhoneOnly(selector) {
            const inputs = document.querySelectorAll(selector);
            inputs.forEach(input => {
                // Prevenir teclas no válidas para teléfono
                input.addEventListener('keypress', function(e) {
                    const char = String.fromCharCode(e.charCode);
                    const allowedChars = /[0-9\s\-()+ ]/;
                    if (!allowedChars.test(char)) {
                        e.preventDefault();
                    }
                });
                
                // Limpiar caracteres no válidos al escribir
                input.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9\s\-()+ ]/g, '');
                });
                
                // Prevenir pegar texto no válido
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                    const phoneOnly = pastedText.replace(/[^0-9\s\-()+ ]/g, '');
                    this.value = phoneOnly;
                });
            });
        }

        document.addEventListener('livewire:init', () => {
            // Aplicar validación numérica
            makeNumericOnly('input[name="document_number"]');
            // Aplicar validación de teléfono
            makePhoneOnly('input[type="tel"]');
            
            // Scroll suave al formulario
            Livewire.on('scroll-to-form', () => {
                document.getElementById('user-form').scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });
        
        // Aplicar cuando se carga la página
        document.addEventListener('DOMContentLoaded', function() {
            makeNumericOnly('input[name="document_number"]');
            makePhoneOnly('input[type="tel"]');
        });
    </script>
</div> 