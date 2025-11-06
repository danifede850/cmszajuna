<div class="flex flex-col gap-3 my-3 p-4">
    {{-- Verificar si $pageContent es un array y no está vacío --}}
    @if (!empty($pageContent) && is_array($pageContent))
        @foreach ($pageContent as $index => $content)
            @if (isset($content['type']))
                {{-- Inicializar data como array vacío para componentes section --}}
                @if ($content['type'] === 'section' && (!isset($content['data']) || !is_array($content['data'])))
                    @php $content['data'] = []; @endphp
                @endif
                
                {{-- Componente optimizado con manejo de errores mejorado --}}
                @php
                    $componentType = 'landing.elements.' . $content['type'];
                    $componentKey = isset($content['id']) && !empty($content['id']) ? $content['id'] : 'component-' . $index;
                    $componentExists = class_exists('App\\Livewire\\Landing\\Elements\\' . ucfirst($content['type']));
                @endphp

                @if($componentExists)
                    @php
                    try {
                    @endphp
                        <div wire:key="{{ $componentKey }}">
                            @livewire($componentType, ['content' => $content])
                        </div>
                    @php
                    } catch (\Exception $error) {
                    @endphp
                        <div class="p-4 my-2 border border-red-200 rounded-lg bg-red-50 dark:bg-red-900/10 dark:border-red-800" role="alert">
                            <p class="text-red-600 dark:text-red-400 text-sm font-medium">
                                <span class="sr-only">Error:</span>
                                Error al cargar el componente: {{ $content['type'] ?? 'desconocido' }}
                            </p>
                            @if (config('app.debug'))
                                <p class="text-red-500 text-xs mt-1">{{ $error->getMessage() }}</p>
                            @endif
                        </div>
                    @php
                    }
                    @endphp
                @else
                    <div class="p-4 my-2 border border-yellow-200 rounded-lg bg-yellow-50 dark:bg-yellow-900/10 dark:border-yellow-800" role="alert">
                        <p class="text-yellow-600 dark:text-yellow-400 text-sm font-medium">
                            <span class="sr-only">Advertencia:</span>
                            Componente no encontrado: {{ $content['type'] ?? 'desconocido' }}
                        </p>
                        @if (config('app.debug'))
                            <p class="text-yellow-500 text-xs mt-1">Clase esperada: App\Livewire\Landing\Elements\{{ ucfirst($content['type']) }}</p>
                        @endif
                    </div>
                @endif
            @else
                <div class="p-4 my-2 border border-yellow-200 rounded-lg bg-yellow-50 dark:bg-yellow-900/10 dark:border-yellow-800" role="alert">
                    <p class="text-yellow-600 dark:text-yellow-400 text-sm font-medium">
                        <span class="sr-only">Advertencia:</span>
                        Componente no válido: falta el tipo
                    </p>
                </div>
            @endif
        @endforeach
    @else
        <div class="p-6 text-center border border-gray-200 rounded-lg bg-gray-50 dark:bg-gray-900/10 dark:border-gray-800">
            <p class="text-gray-500 dark:text-gray-400">No hay contenido para mostrar en esta página.</p>
        </div>
    @endif
</div>

@push('styles')
<style>
    /* Optimización de renderizado */
    .component-loading {
        min-height: 2rem;
        background: linear-gradient(90deg, #f0f0f0 25%, transparent 37%, #f0f0f0 63%);
        background-size: 400% 100%;
        animation: shimmer 1.5s ease-in-out infinite;
    }
    
    @keyframes shimmer {
        0% { background-position: 100% 50%; }
        100% { background-position: -100% 50%; }
    }
    
    /* Mejora de performance para elementos grandes */
    .component-container {
        contain: layout style paint;
        will-change: auto;
    }
</style>
@endpush