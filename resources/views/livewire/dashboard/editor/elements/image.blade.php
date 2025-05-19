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
            src: @entangle('content.src'),
            alt: '{{ $content['alt'] }}',
            redirect: '{{ $content['redirect'] }}',
            colspan: {{ $content['colspan'] }}
        }">
            <div>
                <flux:heading size="lg">Editar imagen</flux:heading>
                <flux:text class="mt-2">Haz cambios a la imagen.</flux:text>
            </div>
            
            <!-- Botones para elegir método de selección de imagen -->
            <div class="flex flex-col space-y-2">
                <flux:heading size="sm">Seleccionar imagen</flux:heading>
                <div class="grid grid-cols-1 gap-2">
                    <flux:input type="file" wire:model="src" label="Subir imagen"/>

                    <button 
                        type="button" 
                        wire:click="abrirSelector"
                        class="w-full px-3 py-2 text-sm rounded-lg border bg-white border-gray-300 hover:bg-gray-50 dark:bg-zinc-800 dark:border-zinc-600 dark:hover:bg-zinc-700 dark:text-zinc-300"
                    >
                        <div class="flex items-center justify-center">
                            <i class="fas fa-folder-open mr-2"></i>
                            <span>Seleccionar del gestor de archivos</span>
                        </div>
                    </button>
                </div>
            </div>
            
            <flux:input label="Alt" placeholder="alt" x-model="alt" />
            <flux:input label="URL de redirección" placeholder="redirección" x-model="redirect" />
            <flux:input label="Colspan" placeholder="colspan" x-model="colspan" type="number" max="12" min="1" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary"
                    @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {src: src, alt: alt, redirect: redirect, colspan: colspan}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">
                    Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
    
    <!-- Incluir el componente del selector de imágenes -->
    @livewire('selector-imagenes')
</x-dashboard.editor.card-elements>