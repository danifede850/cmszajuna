{{-- Ejemplo de demostración del Sistema de Ayuda Contextual --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 space-y-8">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
            Sistema de Ayuda Contextual
        </h1>
        <p class="text-gray-600 dark:text-gray-400">
            Demostración de tooltips informativos con iconos de ayuda
        </p>
    </div>

    {{-- Ejemplo 1: Formulario básico --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
        <div class="flex items-center gap-2 mb-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                Formulario con Ayuda Contextual
            </h2>
            <x-help-tooltip content="Este formulario demuestra cómo usar tooltips de ayuda en campos de entrada." />
        </div>
        
        <div class="space-y-4">
            {{-- Campo con tooltip básico --}}
            <div class="flex items-center gap-2">
                <flux:input 
                    label="Nombre de usuario" 
                    placeholder="Ingresa tu nombre de usuario" 
                    class="flex-1"
                />
                <x-help-tooltip content="El nombre de usuario debe tener entre 3 y 20 caracteres alfanuméricos." />
            </div>

            {{-- Campo con tooltip y validación --}}
            <div class="flex items-center gap-2">
                <flux:input 
                    label="Correo electrónico" 
                    type="email"
                    placeholder="ejemplo@correo.com" 
                    class="flex-1"
                />
                <x-help-tooltip content="Ingresa una dirección de correo válida. Se usará para enviarte notificaciones importantes." />
            </div>

            {{-- Select con tooltip --}}
            <flux:field>
                <div class="flex items-center gap-2">
                    <flux:label>Tipo de cuenta</flux:label>
                    <x-help-tooltip content="Selecciona el tipo de cuenta que mejor se adapte a tus necesidades." />
                </div>
                <flux:select placeholder="Selecciona un tipo">
                    <option value="personal">Personal</option>
                    <option value="business">Empresarial</option>
                    <option value="education">Educativo</option>
                </flux:select>
            </flux:field>

            {{-- Checkbox con tooltip --}}
            <div class="flex items-center gap-2">
                <flux:checkbox label="Acepto los términos y condiciones" />
                <x-help-tooltip content="Al marcar esta casilla, aceptas nuestros términos de servicio y política de privacidad." />
            </div>
        </div>
    </div>

    {{-- Ejemplo 2: Diferentes posiciones de tooltips --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
            Posiciones de Tooltips
        </h2>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-4 border rounded-lg">
                <p class="mb-2">Tooltip Superior</p>
                <x-help-tooltip 
                    content="Este tooltip aparece arriba del icono" 
                    position="top"
                    size="sm"
                />
            </div>
            
            <div class="text-center p-4 border rounded-lg">
                <p class="mb-2">Tooltip Inferior</p>
                <x-help-tooltip 
                    content="Este tooltip aparece debajo del icono" 
                    position="bottom"
                    size="sm"
                />
            </div>
            
            <div class="text-center p-4 border rounded-lg">
                <p class="mb-2">Tooltip Izquierda</p>
                <x-help-tooltip 
                    content="Este tooltip aparece a la izquierda del icono" 
                    position="left"
                    size="sm"
                />
            </div>
            
            <div class="text-center p-4 border rounded-lg">
                <p class="mb-2">Tooltip Derecha</p>
                <x-help-tooltip 
                    content="Este tooltip aparece a la derecha del icono" 
                    position="right"
                    size="sm"
                />
            </div>
        </div>
    </div>

    {{-- Ejemplo 3: Diferentes tamaños --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
            Tamaños de Iconos
        </h2>
        
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2">
                <span>Micro:</span>
                <x-help-tooltip content="Icono muy pequeño" size="micro" />
            </div>
            
            <div class="flex items-center gap-2">
                <span>Pequeño:</span>
                <x-help-tooltip content="Icono pequeño" size="xs" />
            </div>
            
            <div class="flex items-center gap-2">
                <span>Mediano:</span>
                <x-help-tooltip content="Icono mediano" size="sm" />
            </div>
            
            <div class="flex items-center gap-2">
                <span>Grande:</span>
                <x-help-tooltip content="Icono grande" size="md" />
            </div>
        </div>
    </div>

    {{-- Ejemplo 4: Configuración de sección (similar a la implementada) --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
        <div class="flex items-center gap-2 mb-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                Configuración de Sección
            </h2>
            <x-help-tooltip content="Configura las propiedades de visualización de la sección." />
        </div>
        
        <div class="space-y-4">
            {{-- Columnas --}}
            <div class="flex items-center gap-2">
                <flux:input 
                    label="Número de columnas" 
                    type="number" 
                    min="1" 
                    max="12" 
                    value="2"
                    class="flex-1"
                />
                <x-help-tooltip content="{{ config('help.sections.columns') }}" />
            </div>

            {{-- Colspan --}}
            <div class="flex items-center gap-2">
                <flux:input 
                    label="Colspan" 
                    type="number" 
                    min="1" 
                    max="12" 
                    value="1"
                    class="flex-1"
                />
                <x-help-tooltip content="{{ config('help.sections.colspan') }}" />
            </div>

            {{-- Configuración de fondo --}}
            <flux:field>
                <div class="flex items-center gap-2">
                    <flux:label>Fondo de sección</flux:label>
                    <x-help-tooltip content="{{ config('help.sections.show_section_bg') }}" />
                </div>
                <flux:checkbox label="Mostrar fondo personalizado" />
            </flux:field>
        </div>
    </div>

    {{-- Ejemplo 5: Botones con tooltips --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
            Botones de Acción con Ayuda
        </h2>
        
        <div class="flex gap-4">
            <flux:tooltip content="{{ config('help.general.save_changes') }}" position="bottom">
                <flux:button variant="primary">
                    Guardar
                </flux:button>
            </flux:tooltip>
            
            <flux:tooltip content="{{ config('help.general.cancel') }}" position="bottom">
                <flux:button variant="ghost">
                    Cancelar
                </flux:button>
            </flux:tooltip>
            
            <flux:tooltip content="{{ config('help.general.delete') }}" position="bottom">
                <flux:button variant="danger">
                    Eliminar
                </flux:button>
            </flux:tooltip>
        </div>
    </div>

    {{-- Información del sistema --}}
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
        <div class="flex items-start">
            <svg class="w-6 h-6 text-blue-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-2">
                    Cómo usar el Sistema de Ayuda
                </h3>
                <div class="text-blue-800 dark:text-blue-200 space-y-2">
                    <p><strong>1. Componente básico:</strong> <code>&lt;x-help-tooltip content="Tu texto de ayuda" /&gt;</code></p>
                    <p><strong>2. Con configuración:</strong> Los textos se definen en <code>config/help.php</code></p>
                    <p><strong>3. Acceso desde PHP:</strong> <code>config('help.sections.columns')</code></p>
                    <p><strong>4. Helper class:</strong> <code>HelpTextHelper::get('sections.columns')</code></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 