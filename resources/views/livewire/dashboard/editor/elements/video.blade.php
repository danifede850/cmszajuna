<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']">
    @if(!empty($content['videoUrl']))
        <div class="w-full">
            @if(!empty($content['title']))
                <h3 class="text-lg font-medium mb-2">{{ $content['title'] }}</h3>
            @endif
            <video 
                class="w-full rounded-xl shadow-md" 
                @if($content['controls']) controls @endif
                @if($content['muted']) muted @endif
            >
                <source src="{{ $content['videoUrl'] }}" type="video/mp4">
                Tu navegador no soporta la reproducción de videos.
            </video>
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="video" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay video cargado</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para cargar un video</flux:text>
        </div>
    @endif

    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96 overflow-hidden">
        <div class="space-y-6" x-data="{
            videoUrl: @entangle('content.videoUrl'),
            title: @entangle('content.title'),
            autoplay: @entangle('content.autoplay'),
            controls: @entangle('content.controls'),
            loop: @entangle('content.loop'),
            muted: @entangle('content.muted'),
            colspan: @entangle('content.colspan'),
        }">
            <div>
                <flux:heading size="lg">Editar video</flux:heading>
                <flux:text class="mt-2">Configura el componente de video.</flux:text>
            </div>
            
            <flux:input label="Título del video" placeholder="Título (opcional)" x-model="title" />
            <flux:input label="URL del video" placeholder="URL del archivo .mp4" x-model="videoUrl" />
            
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del video</flux:heading>
                <div class="mt-4 space-y-2">
                    <flux:field>
                        <flux:checkbox label="Mostrar controles" x-model="controls" />
                    </flux:field>
                    <flux:field>
                        <flux:checkbox label="Reproducción automática" x-model="autoplay" />
                    </flux:field>
                    <flux:field>
                        <flux:checkbox label="Reproducir en bucle" x-model="loop" />
                    </flux:field>
                    <flux:field>
                        <flux:checkbox label="Silenciado" x-model="muted" />
                    </flux:field>
                </div>
            </div>
            
            <flux:input label="Colspan" placeholder="Ancho (1-12)" x-model="colspan" type="number" max="12" min="1" />
            
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary"
                    @click="$dispatch('edit-element', {
                        id: {{ $content['id'] }}, 
                        object: {
                            videoUrl: videoUrl, 
                            title: title,
                            autoplay: autoplay,
                            controls: controls,
                            loop: loop,
                            muted: muted,
                            colspan: colspan
                        }
                    }), $flux.modal('edit-element-{{ $content['id'] }}').close()">
                    Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements> 