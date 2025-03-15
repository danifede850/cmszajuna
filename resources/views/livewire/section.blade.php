<div class="container mx-auto rounded-lg border border-dashed border-zinc-700 hover:border-zinc-500 p-4 space-y-4 col-span-{{ $data['colspan'] ? $data['colspan'] : 1 }}">
    <div class="flex justify-between items-center">
        <flux:heading>{{ $data['type'] }}</flux:heading>
        {{ json_encode($data) }}
        <div>
            <flux:modal.trigger name="edit-section-{{ $data['id'] }}">
                <flux:button variant="ghost" icon="cog-6-tooth" />
            </flux:modal.trigger>
            <flux:modal.trigger name="delete-section-{{ $data['id'] }}">
                <flux:button variant="ghost" icon="trash" />
            </flux:modal.trigger>

            <flux:modal name="edit-section-{{ $data['id'] }}" class="md:w-96">
                <div class="space-y-6">
                    <div>
                        <flux:heading size="lg">Configuración</flux:heading>
                        <flux:subheading>Configura la sección</flux:subheading>
                    </div>
                
                    <flux:input label="Columnas" placeholder="Número de columnas" type="number" wire:model.live="data.columns" />
                    <flux:input label="Numero de espacios" placeholder="Número deespacios" type="number" wire:model.live="data.colspan" />
                </div>
            </flux:modal>

            <flux:modal name="delete-section-{{ $data['id'] }}" class="min-w-[22rem]">
                <div class="space-y-6">
                    <div>
                        <flux:heading size="lg">¿Estás seguro de querer eliminar esta sección?</flux:heading>

                        <flux:subheading>
                            <p>Esta acción no se puede revertir.</p>
                        </flux:subheading>
                    </div>

                    <div class="flex gap-2">
                        <flux:spacer />

                        <flux:modal.close>
                            <flux:button variant="ghost">Cancelar</flux:button>
                        </flux:modal.close>

                        <flux:button wire:click="delete" type="submit" variant="danger">Eliminar sección</flux:button>
                    </div>
                </div>
            </flux:modal>
        </div>
    </div>
    
    {{-- Subsecciones --}}
    <div class="pl-4 gap-4 grid grid-cols-{{ $data['columns'] ? $data['columns'] : 1 }}">
        @foreach ($data['data'] ?? [] as $subsection)
            @livewire('section', 
                ['data' => $subsection, 'parentId' => $data['id']],
                key('section-' . $subsection['id'])
            )
        @endforeach
    </div>

    <flux:button 
        wire:click="addSubSection"
        wire:loading.attr="disabled"
        icon="plus" 
        class="w-full cursor-pointer">
        Agregar Subsección
    </flux:button>
</div>