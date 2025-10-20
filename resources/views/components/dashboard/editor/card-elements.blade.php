@props(['content', 'icon', 'noColspan' => false])
<div class="card-element-container border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden bg-white dark:bg-zinc-900 shadow-md transition-all hover:shadow-lg m-2 gap-1 h-fit @if(!$noColspan) col-span-{{ $content['colspan'] ?? 1 }} @endif @if(isset($content['type']) && $content['type'] === 'section' && isset($content['columns'])) grid grid-cols-{{ $content['columns'] }} @else grid grid-cols-1 @endif"
    wire:key="card-element-{{ $content['id'] }}"
    x-data="{
    content: @js($content),

    findAndRemoveElement(items, id) {
        for (let i = 0; i < items.length; i++) {
            if (items[i].id === id) {
                items.splice(i, 1);
                return true;
            }
            if (items[i].data && items[i].data.length > 0) {
                if (this.findAndRemoveElement(items[i].data, id)) {
                    return true;
                }
            }
        }
        return false;
    },

    findAndEditElement(items, id, object) {
        for (let i = 0; i < items.length; i++) {
            if (items[i].id === id) {
                items[i] = {...items[i], ...object};
                return true;
            }
            if (items[i].data && items[i].data.length > 0) {
                if (this.findAndEditElement(items[i].data, id, object)) {
                    return true;
                }
            }
        }
        return false;
    },

    removeElement(id) {
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        if (this.findAndRemoveElement(editorPage, id)) {
            localStorage.setItem('editor-page', JSON.stringify(editorPage));
            window.location.reload();
        }
        $flux.modal('delete-element-' + id).close();
    },

    editElement(id, object) {
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        if (this.findAndEditElement(editorPage, id, object)) {
            localStorage.setItem('editor-page', JSON.stringify(editorPage));
            // Actualizar el estado local sin recargar la página
            this.content = editorPage.find(item => item.id === id) || this.content;
            // Solo recargar si es necesario (por ejemplo, para cambios de layout)
            if (object.colspan !== undefined || object.columns !== undefined) {
                setTimeout(() => window.location.reload(), 100);
            }
        }
    },

    moveElementUp(id) {
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        if (this.findAndMoveElement(editorPage, id, 'up')) {
            localStorage.setItem('editor-page', JSON.stringify(editorPage));
            window.location.reload();
        }
    },

    moveElementDown(id) {
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        if (this.findAndMoveElement(editorPage, id, 'down')) {
            localStorage.setItem('editor-page', JSON.stringify(editorPage));
            window.location.reload();
        }
    },

    moveElementLeft(id) {
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        if (this.findAndMoveElement(editorPage, id, 'left')) {
            localStorage.setItem('editor-page', JSON.stringify(editorPage));
            window.location.reload();
        }
    },

    moveElementRight(id) {
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        if (this.findAndMoveElement(editorPage, id, 'right')) {
            localStorage.setItem('editor-page', JSON.stringify(editorPage));
            window.location.reload();
        }
    },

    findAndMoveElement(items, id, direction) {
        for (let i = 0; i < items.length; i++) {
            if (items[i].id === id) {
                const elementToMove = items[i];
                let newIndex;
                
                // Determinar el nuevo índice según la dirección
                if (direction === 'up' || direction === 'left') {
                    newIndex = i - 1;
                } else if (direction === 'down' || direction === 'right') {
                    newIndex = i + 1;
                }
                
                // Verificar límites del array
                if (newIndex < 0 || newIndex >= items.length) {
                    return false;
                }
                
                // Intercambiar elementos
                [items[i], items[newIndex]] = [items[newIndex], items[i]];
                return true;
            }
            if (items[i].data && items[i].data.length > 0) {
                if (this.findAndMoveElement(items[i].data, id, direction)) {
                    return true;
                }
            }
        }
        return false;
    },

}" @edit-element.window="editElement($event.detail.id, $event.detail.object)">
    <div class="contents">
        <div
            class="col-span-full flex justify-between overflow-y-auto items-center p-3 bg-zinc-50 dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700">
            <div class="flex items-center gap-2">
                <div class="flex items-center justify-center rounded-full w-8 h-8 bg-accent/10 text-accent">
                    <flux:icon :name="$icon" class="w-4 h-4" />
                </div>
                <flux:heading size="sm" class="text-zinc-800 dark:text-zinc-200 font-semibold capitalize">
                    {{ $content['type'] }}
                    @if (isset($content['columns']))
                        <span class="text-xs text-zinc-500 dark:text-zinc-400 ml-2">{{ $content['columns'] }} columna(s)</span>
                    @endif
                    @if (isset($content['colspan']))
                        <span class="text-xs text-zinc-500 dark:text-zinc-400 ml-2">{{ $content['colspan'] }} Espacios</span>
                    @endif
                </flux:heading>
            </div>
            <div class="flex gap-1 items-center overflow-x-auto min-w-0">
                <!-- Botones de navegación principales (siempre visibles) -->
                <flux:tooltip content="{{ config('help.general.move_up') }}" position="bottom">
                    <flux:button size="xs" icon="arrow-up" variant="ghost"
                        class="hover:text-accent transition-colors duration-200 p-1 flex-shrink-0"
                        x-on:click="moveElementUp({{ $content['id'] }})">
                    </flux:button>
                </flux:tooltip>
                
                <flux:tooltip content="{{ config('help.general.move_down') }}" position="bottom">
                    <flux:button size="xs" icon="arrow-down" variant="ghost"
                        class="hover:text-accent transition-colors duration-200 p-1 flex-shrink-0"
                        x-on:click="moveElementDown({{ $content['id'] }})">
                    </flux:button>
                </flux:tooltip>
                
                <!-- Botones de editar y eliminar (siempre visibles) -->
                <flux:tooltip content="{{ config('help.general.edit') }}" position="bottom">
                    <flux:button size="xs" icon="pencil" variant="ghost"
                        class="hover:text-accent transition-colors duration-200 p-1 flex-shrink-0"
                        x-on:click="$flux.modal('edit-element-' + {{ $content['id'] }}).show()">
                    </flux:button>
                </flux:tooltip>
                
                <!-- Botón de eliminar con tooltip correctamente estructurado -->
                <flux:modal.trigger name="delete-element-{{ $content['id'] }}">
                    <flux:tooltip content="{{ config('help.general.delete') }}" position="bottom">
                        <flux:button size="xs" icon="trash" variant="ghost"
                            class="hover:text-red-500 transition-colors duration-200 p-1 flex-shrink-0">
                        </flux:button>
                    </flux:tooltip>
                </flux:modal.trigger>

                <!-- Botones de movimiento lateral (siempre visibles) -->
                <flux:tooltip content="Mover a la izquierda" position="bottom">
                    <flux:button size="xs" icon="arrow-left" variant="ghost"
                        class="hover:text-accent transition-colors duration-200 p-1 flex-shrink-0"
                        x-on:click="moveElementLeft({{ $content['id'] }})">
                    </flux:button>
                </flux:tooltip>
                
                <flux:tooltip content="Mover a la derecha" position="bottom">
                    <flux:button size="xs" icon="arrow-right" variant="ghost"
                        class="hover:text-accent transition-colors duration-200 p-1 flex-shrink-0"
                        x-on:click="moveElementRight({{ $content['id'] }})">
                    </flux:button>
                </flux:tooltip>

                <!-- Botón de agregar contenido (solo para secciones) -->
                @if ($content['type'] === 'section')
                    <flux:tooltip content="{{ config('help.general.add_content') }}" position="bottom">
                        <livewire:dashboard.editor.add-content :contentId="$content['id']" size="xs" variant="ghost" />
                    </flux:tooltip>
                @endif
            </div>
        </div>
        {{ $slot }}
        
        <!-- Modal de eliminación posicionado fuera del área de botones -->
        <flux:modal name="delete-element-{{ $content['id'] }}" class="min-w-[22rem]">
            <div class="space-y-6">
                <div class="p-4">
                    <flux:heading size="lg">¿Estás seguro de querer eliminar este elemento?</flux:heading>
                    <flux:text class="mt-2">
                        <p>Esta acción no se puede revertir.</p>
                    </flux:text>
                </div>
                <div class="flex gap-2">
                    <flux:spacer />
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancelar</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="danger" x-on:click="removeElement({{ $content['id'] }})">
                        Eliminar elemento
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    </div>
</div>
