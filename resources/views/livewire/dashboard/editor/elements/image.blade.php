<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']">
    @if (($content['src']) != '')
        <img src="{{ $content['src'] }}" alt="{{ $content['alt'] }}" class="w-full h-full object-cover">
    @else
        <div
            class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="photo" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay imagen seleccionada</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para
                seleccionar una imagen</flux:text>
        </div>
    @endif
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96 overflow-hidden">
        <div class="space-y-6" x-data="{
            src: '{{ $content['src'] }}',
            alt: '{{ $content['alt'] }}',
            redirect: '{{ $content['redirect'] }}',
            colspan: {{ $content['colspan'] }},
        }">
            <div>
                <flux:heading size="lg">Editar imagen</flux:heading>
                <flux:text class="mt-2">Haz cambios a la imagen.</flux:text>
            </div>
            <flux:input type="file" wire:model="src" label="Imagen"/>
            <flux:input label="Alt" placeholder="alt" x-model="alt" />
            <flux:input label="URL de redirección" placeholder="redirección" x-model="redirect" />
            <flux:input label="Colspan" placeholder="colspan" x-model="colspan" type="number" max="12" min="1" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary"
                    @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {src: {{ $content['src'] }}, alt: alt, redirect: redirect, colspan: colspan}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">
                    Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements>