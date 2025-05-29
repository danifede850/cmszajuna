<div>
    <x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'chevron-down'">
        <!-- Vista previa del componente Campesena Desplegable -->
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="chevron-down" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">Campesena Desplegable</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Componente en desarrollo</flux:text>
        </div>

        <!-- Modal de edición -->
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[600px]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Editar Campesena Desplegable</flux:heading>
                    <flux:text class="mt-2">Configura el componente desplegable de Campesena.</flux:text>
                </div>

                <!-- Aquí irán los campos de edición -->
                <div class="space-y-4">
                    <flux:text class="text-zinc-500">Campos de edición pendientes de implementar</flux:text>
                </div>

                <!-- Botones de acción -->
                <div class="flex justify-between">
                    <flux:button wire:click="$parent.deleteElement('{{ $content['id'] }}')" variant="danger" size="sm">
                        Eliminar
                    </flux:button>
                    
                    <div class="flex gap-2">
                        <flux:button 
                            @click="$flux.modal('edit-element-{{ $content['id'] }}').close()" 
                            variant="ghost"
                        >
                            Cancelar
                        </flux:button>
                        <flux:button wire:click="saveChanges" variant="primary">
                            Guardar cambios
                        </flux:button>
                    </div>
                </div>
            </div>
        </flux:modal>
    </x-dashboard.editor.card-elements>
</div> 