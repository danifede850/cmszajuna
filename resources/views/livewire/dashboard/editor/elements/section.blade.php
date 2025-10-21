<section>
    <x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'square-3-stack-3d'">
        @if (count($content['data']) > 0)
            @foreach ($content['data'] as $child)
                @livewire('dashboard.editor.elements.' . $child['type'], ['content' => $child, 'parentId' => $content['id'], 'pageId' => $pageId])
            @endforeach
        @else
            @for ($i = 0; $i < $content['columns']; $i++)
                <div
                    class="border border-dashed border-zinc-200 dark:border-zinc-700 rounded-md p-3 flex items-center justify-center bg-zinc-50/50 dark:bg-zinc-800/50 transition-all hover:bg-zinc-50 dark:hover:bg-zinc-800 m-4">
                    <span class="text-sm text-zinc-400 dark:text-zinc-500">Sin contenido</span>
                </div>
            @endfor
        @endif
    </x-dashboard.editor.card-elements>
    
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96">
        <div class="space-y-6" x-data="{
            columns: {{ $content['columns'] }},
            colspan: {{ $content['colspan'] }},
            minSize: true,
        }">
            <div>
                <flux:heading size="lg">Editar sección</flux:heading>
                <flux:text class="mt-2">Haz cambios a la sección. Las secciones tienen un tamaño mínimo para facilitar la edición.</flux:text>
            </div>
            
            <div class="space-y-4">
                <flux:field>
                    <flux:label>Número de columnas</flux:label>
                    <flux:input placeholder="1-12" x-model="columns" type="number" max="12" min="1" />
                    <flux:text class="text-xs text-gray-500">Determina cuántas columnas tendrá esta sección</flux:text>
                    @error('content.columns') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                </flux:field>
                
                <flux:field>
                    <flux:label>Ancho de la sección (colspan)</flux:label>
                    <flux:input placeholder="1-12" x-model="colspan" type="number" max="12" min="1" />
                    <flux:text class="text-xs text-gray-500">Determina cuánto espacio ocupa esta sección en su contenedor padre</flux:text>
                    @error('content.colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                </flux:field>
                
                <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <flux:text class="text-sm text-blue-800 dark:text-blue-200 font-medium">Tamaño mínimo garantizado</flux:text>
                    </div>
                    <flux:text class="text-xs text-blue-700 dark:text-blue-300 mt-1">Las secciones tienen un tamaño mínimo de 200px de ancho y 120px de alto para facilitar la edición sin superposiciones.</flux:text>
                </div>
            </div>
            
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary" @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {columns: columns, colspan: colspan}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</section>
