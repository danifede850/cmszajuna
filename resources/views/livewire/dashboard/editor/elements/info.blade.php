<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'info'">
    <div class="p-4 bg-white dark:bg-zinc-800">
        <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-200 mb-2">{{ $content['title'] ?? 'Título del bloque de información' }}</h3>
        <p class="text-zinc-600 dark:text-zinc-400">{{ $content['description'] ?? 'Descripción del bloque de información' }}</p>
    </div>
    
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96 overflow-hidden">
        <div class="space-y-6" x-data="{
            title: @entangle('content.title'),
            description: @entangle('content.description'),
            colspan: {{ $content['colspan'] }},
            imageUrl: '{{ $content['imageUrl'] ?? '' }}'
        }">
            <div>
                <flux:heading size="lg">Editar bloque de información</flux:heading>
                <flux:text class="mt-2">Haz cambios al bloque de información.</flux:text>
            </div>
            <flux:input label="Título" placeholder="Título" x-model="title" />
            <flux:textarea label="Descripción" placeholder="Descripción" x-model="description" />
            
            <div>
                <flux:label>Imagen</flux:label>
                <div class="mt-1 flex items-center">
                    @if($content['imageUrl'])
                    <div class="w-20 h-20 rounded-full overflow-hidden bg-gray-100 mr-3">
                        <img src="{{ $content['imageUrl'] }}" alt="Imagen actual" class="w-full h-full object-cover">
                    </div>
                    @endif
                    <input type="file" wire:model="image" accept="image/*" class="flex-1">
                </div>
                @error('image') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                <div wire:loading wire:target="image" class="text-sm text-blue-600">Subiendo imagen...</div>
            </div>
            
            <flux:input label="Colspan" placeholder="colspan" x-model="colspan" type="number" max="12" min="1" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary"
                    @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {title: title, description: description, colspan: colspan, imageUrl: '{{ $content['imageUrl'] ?? '' }}'}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">
                    Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements> 