<x-layouts.app>
    <div class="container mx-auto"
        x-data="{
            clearEditorData() {
                // Usar un evento global para comunicarse con el componente editor-body
                window.dispatchEvent(new CustomEvent('clear-editor-page'));
                
                // Cerrar el modal de confirmación usando Flux
                $flux.modal('confirm-clear').close();
                
                // Mostrar toast usando el componente Livewire con formato correcto de parámetros
                Livewire.dispatch('showToastMessage', { 
                    params: {
                        text: 'Contenido eliminado correctamente',
                        variant: 'success',
                        duration: 3000
                    }
                });
            }
        }">
        <!-- Editor Header -->
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl">Editor de Página</flux:heading>
            <div class="flex items-center gap-4">
                <flux:badge color="yellow" icon="cloud-alert">Sin guardar</flux:badge>
                <flux:separator vertical />

                <flux:tooltip content="Vista previa">
                    <flux:button icon="eye" variant="ghost" />
                </flux:tooltip>
                <flux:tooltip content="Copiar">
                    <flux:button icon="clipboard" variant="ghost" />
                </flux:tooltip>
                <flux:tooltip content="Limpiar todo">
                    <flux:modal.trigger name="confirm-clear">
                        <flux:button icon="trash" variant="ghost" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300" />
                    </flux:modal.trigger>
                </flux:tooltip>
                <flux:tooltip content="Guardar">
                    <flux:button id="save-page" icon="save" variant="primary">Guardar</flux:button>
                </flux:tooltip>
            </div>
        </div>
        <flux:separator class="my-4" />
        <div id="editor-body-container">
            @include('livewire.dashboard.editor-body')
        </div>

        <!-- Modal de confirmación usando Flux -->
        <flux:modal name="confirm-clear" :dismissible="false" class="min-w-[22rem] space-y-6">
            <div>
                <flux:heading size="lg">¿Eliminar todo el contenido?</flux:heading>
                <flux:subheading>
                    <p>Estás a punto de eliminar todo el contenido del editor.</p>
                    <p>Esta acción no se puede deshacer.</p>
                </flux:subheading>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button @click="clearEditorData()" variant="danger">Confirmar</flux:button>
            </div>
        </flux:modal>
    </div>

    <!-- Componente Toast de Livewire -->
    <livewire:toast />

    <script>
        document.getElementById('save-page').addEventListener('click', function() {
            // Recuperar el estado del editor desde localStorage
            const editorState = localStorage.getItem('editor-page');
            
            // Aquí puedes implementar la lógica para guardar el estado en la base de datos
            // Por ejemplo, mediante una petición AJAX
            
            // Mostrar toast usando el componente Livewire con formato correcto de parámetros
            Livewire.dispatch('showToastMessage', { 
                params: {
                    text: 'Estado del editor guardado en localStorage',
                    variant: 'success',
                    duration: 3000
                }
            });
        });
    </script>
</x-layouts.app>
