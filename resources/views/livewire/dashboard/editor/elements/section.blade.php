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
            <x-help.field 
                label="Columnas" 
                help="{{ config('help.sections.columns') }}"
                help-position="right"
            >
                <flux:input placeholder="columnas" x-model="columns" type="number" max="12" min="1" />
            </x-help.field>
            
            <x-help.field 
                label="Colspan" 
                help="{{ config('help.sections.colspan') }}"
                help-position="right"
            >
                <flux:input placeholder="colspan" x-model="colspan" type="number" max="12" min="1" />
            </x-help.field>
            
            <!-- Configuración de apariencia de la sección -->
            <x-help.section 
                title="Apariencia de la sección"
                help="Configura los estilos visuales de esta sección para destacarla del contenido general."
                variant="highlighted"
            >
                <x-help.field 
                    label="Fondo de sección" 
                    help="{{ config('help.sections.show_section_bg') }}"
                >
                    <flux:checkbox label="Mostrar fondo de sección" wire:model.live="showSectionBg" />
                </x-help.field>

                <div x-show="$wire.showSectionBg" class="space-y-4">
                    <x-help.field 
                        label="Color de fondo" 
                        help="{{ config('help.sections.section_bg_color') }}"
                    >
                        <div class="flex space-x-2">
                            <input type="color" wire:model="sectionBgColor" class="h-10 w-10 rounded border" />
                            <flux:input wire:model="sectionBgColor" placeholder="ej: #f8f9fa" class="flex-1" />
                        </div>
                    </x-help.field>
                    
                    <x-help.field 
                        label="Radio de borde (px)" 
                        help="{{ config('help.sections.section_border_radius') }}"
                    >
                        <flux:input wire:model="sectionBorderRadius" placeholder="ej: 12px" />
                    </x-help.field>
                    
                    <x-help.field 
                        label="Padding interno (px)" 
                        help="{{ config('help.sections.section_padding') }}"
                    >
                        <flux:input wire:model="sectionPadding" placeholder="ej: 20px" />
                    </x-help.field>
                </div>
            </x-help.section>
            
            <div class="flex">
                <flux:spacer />
                <div class="flex items-center gap-2">
                    <flux:button wire:click="updateSectionConfig" variant="ghost" class="mr-2">
                        Aplicar estilo
                    </flux:button>
                    <x-help-tooltip content="Aplica los cambios de estilo inmediatamente sin cerrar el modal." size="micro" />
                </div>
                <div class="flex items-center gap-2">
                    <flux:button type="submit" variant="primary" @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {
                        columns: columns, 
                        colspan: colspan,
                        showSectionBg: $wire.showSectionBg,
                        sectionBgColor: $wire.sectionBgColor,
                        sectionBorderRadius: $wire.sectionBorderRadius,
                        sectionPadding: $wire.sectionPadding
                    }}), $flux.modal('edit-element-{{ $content['id'] }}').close()">Guardar cambios</flux:button>
                    <x-help-tooltip content="{{ config('help.general.save_changes') }}" size="micro" />
                </div>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements>