<x-layouts.app>
    <div class="container mx-auto">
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
                <flux:tooltip content="Guardar">
                    <flux:button id="save-page" icon="save" variant="primary">Guardar</flux:button>
                </flux:tooltip>
            </div>
        </div>
        <flux:separator class="my-4" />
        @include('livewire.dashboard.editor-body')
    </div>

    <script>
        document.getElementById('save-page').addEventListener('click', function() {
            // Recuperar el estado del editor desde localStorage
            const editorState = localStorage.getItem('editor-page');
            
            // Aquí puedes implementar la lógica para guardar el estado en la base de datos
            // Por ejemplo, mediante una petición AJAX
            
            alert('Estado del editor guardado en localStorage. Implementa la función para guardar en la base de datos.');
            
            // También podrías redirigir a otra página después de guardar
            // window.location.href = '/dashboard';
        });
    </script>
</x-layouts.app>
