@php
    $colspan = $content['colspan'] ?? 1;
    $colspanClass = $colspan > 1 ? 'col-span-' . $colspan : '';
@endphp
<section class="{{ $colspanClass }}">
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
            showSectionBg: false,
            sectionBgColor: '{{ $content['sectionBgColor'] ?? '#f8f9fa' }}',
            sectionPadding: '{{ $content['sectionPadding'] ?? '20px' }}',
            minSize: true,
            parentColumns: 12,
            init() {
                this.getParentColumns();
            },
            getParentColumns() {
                try {
                    const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
                    const parentSection = this.findParentSection(editorPage, {{ $parentId ?? 'null' }});
                    if (parentSection && parentSection.columns) {
                        this.parentColumns = parentSection.columns;
                    }
                } catch (e) {
                    console.error('Error al obtener columnas del padre:', e);
                }
            },
            findParentSection(content, parentId) {
                if (!parentId) return null;
                for (let item of content) {
                    if (item.id === parentId && item.type === 'section') {
                        return item;
                    }
                    if (item.data && item.data.length > 0) {
                        const found = this.findParentSection(item.data, parentId);
                        if (found) return found;
                    }
                }
                return null;
            },
            validateColspan() {
                if (this.colspan > this.parentColumns) {
                    this.colspan = this.parentColumns;
                    alert(`El ancho se ha limitado a ${this.parentColumns} columnas para evitar desbordamiento en la sección padre.`);
                }
            }
        }">
            <div>
                <flux:heading size="lg">Editar sección</flux:heading>
                <flux:text class="mt-2">Haz cambios a la sección. Las secciones tienen un tamaño mínimo para facilitar la edición.</flux:text>
            </div>
            
            <div class="space-y-4 p-2">
                <flux:field>
                    <flux:label>Número de columnas</flux:label>
                    <flux:input placeholder="1-12" x-model="columns" type="number" max="12" min="1" />
                    <flux:text class="text-xs text-gray-500">Determina cuántas columnas tendrá esta sección</flux:text>
                    @error('content.columns') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                </flux:field>
                
                <flux:field>
                    <flux:label>Ancho de la sección (colspan)</flux:label>
                    <div class="flex items-center gap-2">
                        <flux:input 
                            placeholder="1-12" 
                            x-model.number="colspan" 
                            type="number" 
                            x-bind:max="parentColumns" 
                            min="1"
                            @change="validateColspan()"
                            class="flex-1" />
                    </div>
                    <flux:text class="text-xs text-gray-500">
                        Determina cuánto espacio ocupa esta sección en su contenedor padre. 
                        <span x-show="parentColumns < 12">
                            Máximo: <span x-text="parentColumns"></span> columnas (según la sección padre).
                        </span>
                        <span x-show="parentColumns >= 12">
                            Máximo: 12 columnas.
                        </span>
                    </flux:text>
                    @error('content.colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    
                    @if(session('colspan-warning'))
                        <div class="mt-2 p-2 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-lg">
                            <div class="flex items-start">
                                <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <p class="text-amber-800 dark:text-amber-200 text-xs">{{ session('colspan-warning') }}</p>
                            </div>
                        </div>
                    @endif
                </flux:field>
                
                <!-- Configuración de estilo -->
                <div class="border-t pt-4">
                    <flux:heading size="sm" class="mb-4">Configuración de estilo</flux:heading>
                    
                    <flux:field>
                        <flux:label>Padding de la sección</flux:label>
                        <flux:input placeholder="20px" x-model="sectionPadding" type="text" />
                        <flux:text class="text-xs text-gray-500">Espaciado interno de la sección (ej: 20px, 1rem, 2em)</flux:text>
                    </flux:field>
                    
                    <div class="space-y-3">
                        <div class="flex items-center gap-2">
                            <flux:checkbox x-model="showSectionBg" label="Mostrar color de fondo" />
                        </div>
                        
                        <div x-show="showSectionBg" class="space-y-2">
                            <flux:field>
                                <flux:label>Color de fondo</flux:label>
                                <div class="flex gap-2">
                                    <flux:input x-model="sectionBgColor" type="color" class="w-16 h-10" />
                                    <flux:input x-model="sectionBgColor" type="text" placeholder="#f8f9fa" class="flex-1" />
                                </div>
                                <flux:text class="text-xs text-gray-500">Color de fondo de la sección</flux:text>
                            </flux:field>
                        </div>
                    </div>
                </div>
                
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
                <flux:button type="submit" variant="primary" @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {columns: columns, colspan: colspan, showSectionBg: showSectionBg, sectionBgColor: sectionBgColor, sectionPadding: sectionPadding}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</section>
