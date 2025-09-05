<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'at-symbol'">
    @if ($content['src'] != '')
        <div class="w-full aspect-video overflow-hidden">
            <a class="twitter-timeline" data-lang="es" href="{{ $content['src'] }}"></a> <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="x" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay timeline de X cargado</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para
                cargar un timeline de X</flux:text>
        </div>
    @endif
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96 overflow-hidden">
        <div class="space-y-6" x-data="{
            src: @entangle('content.src'),
            colspan: @entangle('content.colspan'),
        }">
            <div>
                <flux:heading size="lg">Editar X (Twitter)</flux:heading>
                <flux:text class="mt-2">Haz cambios al timeline de X.</flux:text>
            </div>
            <div class="flex items-start gap-2">
                <flux:field class="flex-1">
                    <flux:label>URL de X</flux:label>
                    <flux:input placeholder="URL de X" x-model="src" />
                </flux:field>
                <x-help.tooltip content="{{ config('help.twitter.src') }}" color="purple" />
            </div>
            
            <div class="flex items-start gap-2">
                <flux:field class="flex-1">
                    <flux:label>Colspan</flux:label>
                    <flux:input placeholder="colspan" x-model="colspan" type="number" max="12" min="1" />
                </flux:field>
                <x-help.tooltip content="{{ config('help.sections.colspan') }}" />
            </div>
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary"
                    @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {src: src, colspan: colspan}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">
                    Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements>