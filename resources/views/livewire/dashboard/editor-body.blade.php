<div class="container mx-auto p-4 space-y-4" 
    x-data="{
        init() {
            // Cargar desde localStorage al iniciar si existe
            const savedPage = localStorage.getItem('editor-page');
            if (savedPage) {
                $wire.set('page', JSON.parse(savedPage));
            }
            
            // Observar cambios en $page y guardar en localStorage
            this.$watch('$wire.page', (value) => {
                localStorage.setItem('editor-page', JSON.stringify(value));
            });
            
            // Escuchar evento para limpiar localStorage
            $wire.on('clearLocalStorage', () => {
                localStorage.removeItem('editor-page');
            });
        }
    }"
    x-init="init"
>
{{ json_encode($page) }}
    @if ($page && count($page) > 0)
        <div class="flex justify-end mb-4">
            <flux:button wire:click="clearPage" variant="danger" size="sm">Limpiar todo</flux:button>
        </div>
        @foreach ($page as $item)
            @livewire('dashboard.' . $item['type'], ['item' => $item], key($item['id']))
        @endforeach
    @else
    <div class="flex flex-col justify-center items-center h-full">
        <flux:icon name="document-text" class="w-10 h-10" />
        <flux:heading size="xl">No hay contenido</flux:heading>
    </div>
    @endif
    <livewire:dashboard.add-content-button />
</div>