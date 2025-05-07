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
        }">
            <div>
                <flux:heading size="lg">Editar bloque de información</flux:heading>
                <flux:text class="mt-2">Haz cambios al bloque de información.</flux:text>
            </div>
            <flux:input label="Título" placeholder="Título" x-model="title" />
            <flux:textarea label="Descripción" placeholder="Descripción" x-model="description" />
            <flux:input label="Colspan" placeholder="colspan" x-model="colspan" type="number" max="12" min="1" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary"
                    @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {title: title, description: description, colspan: colspan}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">
                    Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements> 