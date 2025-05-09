<div class="flex flex-col gap-3 my-3">
    {{-- Verificar si $pageContent es un array y no está vacío --}}
    @if (!empty($pageContent) && is_array($pageContent))
        @foreach ($pageContent as $content)
            @if (isset($content['type']))
                {{-- Inicializar data como array vacío para componentes section --}}
                @if ($content['type'] === 'section' && (!isset($content['data']) || !is_array($content['data'])))
                    @php $content['data'] = []; @endphp
                @endif
                
                {{-- Usar PHP tradicional para manejo de errores en lugar de @try/@catch --}}
                @php
                try {
                    $componentType = 'landing.elements.' . $content['type'];
                    $componentKey = $content['id'] ?? \Illuminate\Support\Str::random();
                @endphp
                    @livewire($componentType, ['content' => $content], key($componentKey))
                @php
                } catch (\Exception $error) {
                @endphp
                    <div class="p-4 my-2 border border-red-200 rounded-lg bg-red-50 dark:bg-red-900/10 dark:border-red-800">
                        <p class="text-red-600 dark:text-red-400 text-sm">Error al cargar el componente: {{ $content['type'] ?? 'desconocido' }}</p>
                    </div>
                @php
                }
                @endphp
            @else
                <div class="p-4 my-2 border border-yellow-200 rounded-lg bg-yellow-50 dark:bg-yellow-900/10 dark:border-yellow-800">
                    <p class="text-yellow-600 dark:text-yellow-400 text-sm">Componente no válido: falta el tipo</p>
                </div>
            @endif
        @endforeach
    @else
        {{-- Diseño moderno para página sin contenido --}}
        <div class="flex flex-col items-center justify-center min-h-[60vh] text-center px-6 py-16 bg-gradient-to-b from-gray-50 via-white to-gray-50 dark:from-gray-800 dark:via-gray-900 dark:to-gray-800">
            <div class="mb-8">
                {{-- SVG más moderno - Ejemplo: Documento vacío o abstracto --}}
                <svg class="w-32 h-32 text-blue-200 dark:text-blue-800" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm0 2h12v10H4V5zm5.707 3.293a1 1 0 010 1.414L8.414 11l1.293 1.293a1 1 0 11-1.414 1.414l-2-2a1 1 0 010-1.414l2-2a1 1 0 011.414 0zM13 9a1 1 0 100 2h-2a1 1 0 100-2h2z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <h2 class="text-4xl font-extrabold text-gray-800 dark:text-gray-100 mb-4 tracking-tight">¡Oops! Contenido Pendiente</h2>
            <p class="text-xl text-gray-500 dark:text-gray-400 max-w-xl mx-auto mb-10">
                Esta sección está esperando su contenido. Vuelve pronto para ver las novedades.
            </p>
            <a href="/" 
               class="inline-flex items-center px-8 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:border-blue-800 focus:ring focus:ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg hover:shadow-xl">
                <svg class="w-4 h-4 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Ir a la Página Principal
            </a>
        </div>
    @endif
</div>