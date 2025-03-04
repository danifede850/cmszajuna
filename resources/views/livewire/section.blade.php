<div class="container mx-auto rounded-lg border border-dashed border-zinc-700 hover:border-zinc-500 p-4 space-y-4 col-span-{{ $data['colspan'] }}">
    <div class="flex justify-between items-center gap-4">
        <flux:heading class="mr-auto">{{ $data['type'] }}</flux:heading>
        <flux:tooltip content="Configuración de la sección">
                <flux:button size="sm" icon="cog-6-tooth" variant="ghost" inset />
        </flux:tooltip>
    </div>
    <div class="grid grid-cols-{{ $data['columns'] }} gap-4">
        @foreach ($data['data'] as $render)
        @livewire($render['type'], ['data' => $render])
        @endforeach
    </div>
    <flux:button icon="plus" class="w-full cursor-pointer"> Agregar Contenido</flux:button>
</div>