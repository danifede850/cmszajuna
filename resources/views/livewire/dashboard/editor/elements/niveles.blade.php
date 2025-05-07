<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'layers'">
    <div class="bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100">
        @if(isset($content['image']) && !empty($content['image']))
            <div class="relative">
                <img src="{{ $content['image'] }}" alt="{{ $content['alt'] ?? 'Nivel' }}" class="w-full h-auto">
            </div>
        @else
            <div class="bg-gray-100 w-full aspect-[3/1] flex items-center justify-center">
                <span class="text-gray-400">Sin imagen</span>
            </div>
        @endif
        
        <div class="p-4">
            <p class="text-gray-700 text-center">{{ $content['description'] ?? 'Afianzamiento de herramientas básicas para la comunicación en inglés.' }}</p>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('close-modal', ({name}) => {
                $flux.modal(name).close();
            });
        });
    </script>

    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96 overflow-hidden">
        <form wire:submit.prevent="saveChanges" class="space-y-6">
            <div>
                <flux:heading size="lg">Editar Nivel</flux:heading>
                <flux:text class="mt-2">Haz cambios al nivel.</flux:text>
            </div>
            
            @if(isset($content['image']) && !empty($content['image']))
                <div class="mb-2">
                    <p class="text-sm text-gray-500 mb-2">Imagen actual:</p>
                    <img src="{{ $content['image'] }}" alt="{{ $content['alt'] ?? 'Nivel' }}" class="w-full h-auto rounded">
                </div>
            @endif
            
            <div>
                <flux:input type="file" wire:model="image" label="Imagen" accept="image/*"/>
                <div wire:loading wire:target="image" class="text-sm text-blue-500 mt-1">
                    Subiendo imagen...
                </div>
                @error('image') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            </div>
            
            <flux:input wire:model.defer="alt" label="Alt (texto alternativo)" placeholder="Descripción de la imagen" />
            
            <flux:textarea wire:model.defer="description" label="Descripción" placeholder="Descripción del nivel" rows="3" />
            
            <flux:input wire:model.defer="colspan" label="Colspan" placeholder="colspan" type="number" max="12" min="1" />
            
            <div class="flex space-x-2">
                <flux:spacer />
                <flux:button type="button" wire:click="addNewLevel" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="addNewLevel">Añadir otro nivel</span>
                    <span wire:loading wire:target="addNewLevel">Añadiendo...</span>
                </flux:button>
                <flux:button type="button" variant="primary" wire:click="saveChanges" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="saveChanges">Guardar cambios</span>
                    <span wire:loading wire:target="saveChanges">Guardando...</span>
                </flux:button>
            </div>
        </form>
    </flux:modal>
</x-dashboard.editor.card-elements>