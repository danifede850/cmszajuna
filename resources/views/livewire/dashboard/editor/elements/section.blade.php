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
        }">
            <div>
                <flux:heading size="lg">Editar sección</flux:heading>
                <flux:text class="mt-2">Haz cambios a la sección.</flux:text>
            </div>
            <flux:input label="Columnas" placeholder="columnas" x-model="columns" type="number" max="12" min="1" />
            <flux:input label="Colspan" placeholder="colspan" x-model="colspan" type="number" max="12" min="1" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary" @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {columns: columns, colspan: colspan}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</section>
