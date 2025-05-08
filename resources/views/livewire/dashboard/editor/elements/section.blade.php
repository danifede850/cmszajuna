<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']">
    @if (count($content['data']) > 0)
        @foreach ($content['data'] as $child)
            @livewire('dashboard.editor.elements.' . $child['type'], ['content' => $child, 'parentId' => $content['id']])
        @endforeach
    @else
        @for ($i = 0; $i < $content['columns']; $i++)
            <div
                class="border border-dashed border-zinc-200 dark:border-zinc-700 rounded-md p-3 flex items-center justify-center bg-zinc-50/50 dark:bg-zinc-800/50 transition-all hover:bg-zinc-50 dark:hover:bg-zinc-800 m-4">
                <span class="text-sm text-zinc-400 dark:text-zinc-500">Sin contenido</span>
            </div>
        @endfor
    @endif
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96">
        <div class="space-y-6" x-data="{
            columns: {{ $content['columns'] }},
            colspan: {{ $content['colspan'] }},
        }">
            <div>
                <flux:heading size="lg">Editar sección</flux:heading>
                <flux:text class="mt-2">Haz cambios a la sección.</flux:text>
            </div>
            <flux:input label="Columnas" placeholder="columnas" x-model="columns" type="number" max="12" min="1" />
            <flux:input label="Colspan" placeholder="colspan" x-model="colspan" type="number" max="12" min="1" />
            
            <!-- Configuración de apariencia de la sección -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Apariencia de la sección</flux:heading>
                <div class="mt-4 space-y-4">
                    <flux:field>
                        <flux:label>Fondo de sección</flux:label>
                        <flux:checkbox label="Mostrar fondo de sección" wire:model.live="showSectionBg" />
                    </flux:field>

                    <div x-show="$wire.showSectionBg" class="space-y-4">
                        <div>
                            <flux:field>
                                <flux:label>Color de fondo</flux:label>
                                <div class="flex space-x-2">
                                    <input type="color" wire:model="sectionBgColor" class="h-10 w-10 rounded border" />
                                    <flux:input wire:model="sectionBgColor" placeholder="ej: #f8f9fa" class="flex-1" />
                                </div>
                            </flux:field>
                        </div>
                        
                        <div>
                            <flux:field>
                                <flux:label>Radio de borde (px)</flux:label>
                                <flux:input wire:model="sectionBorderRadius" placeholder="ej: 12px" />
                            </flux:field>
                        </div>
                        
                        <div>
                            <flux:field>
                                <flux:label>Padding interno (px)</flux:label>
                                <flux:input wire:model="sectionPadding" placeholder="ej: 20px" />
                            </flux:field>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex">
                <flux:spacer />
                <flux:button wire:click="updateSectionConfig" variant="ghost" class="mr-2">
                    Aplicar estilo
                </flux:button>
                <flux:button type="submit" variant="primary" @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {
                    columns: columns, 
                    colspan: colspan,
                    showSectionBg: $wire.showSectionBg,
                    sectionBgColor: $wire.sectionBgColor,
                    sectionBorderRadius: $wire.sectionBorderRadius,
                    sectionPadding: $wire.sectionPadding
                }}), $flux.modal('edit-element-{{ $content['id'] }}').close()">Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements>