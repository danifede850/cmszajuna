<x-layouts.app>
    <div class="flex flex-row gap-4 justify-between">
        <h1 class="text-2xl font-bold"> Editar Página: {{ $page->name }}</h1>
        <div class="flex flex-row gap-4 items-center">
            <flux:badge color="yellow" icon="cloud-alert">Sin guardar</flux:badge>
            <flux:separator vertical />
            <flux:tooltip content="Historial">
                <flux:button size="sm" icon="history" variant="ghost" inset />
            </flux:tooltip>
            <flux:tooltip content="Vista previa">
                <flux:button size="sm" icon="eye" variant="ghost" inset />
            </flux:tooltip>
            <flux:tooltip content="Guardar" class="flex items-center">
                <flux:dropdown>
                    <flux:button size="sm" icon="save" variant="ghost" inset />

                    <flux:menu>
                        <flux:menu.item icon="document-duplicate">Guardar como borrador</flux:menu.item>
                        <flux:menu.item icon="save">Publicar</flux:menu.item>
                    </flux:menu>
                </flux:dropdown>
            </flux:tooltip>
            <flux:tooltip content="Configuración">
                <flux:button size="sm" icon="cog-6-tooth" variant="ghost" inset />
            </flux:tooltip>

        </div>
    </div>
    <flux:separator class="my-4" />
    <div class="container mx-auto mt-4 p-12 flex items-center justify-center">
        <flux:button>Agregar contenido</flux:button>
    </div>
</x-layouts.app>