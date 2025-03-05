<div class="container mx-auto rounded-lg border border-dashed border-zinc-700 hover:border-zinc-500 p-4 space-y-4 col-span-{{ $data['colspan'] }}">
    <div class="flex justify-between items-center gap-4">
        <flux:heading class="mr-auto">{{ $data['type'] }}</flux:heading>
        <flux:tooltip content="Configuración de la sección">
            <flux:button size="sm" icon="cog-6-tooth" variant="ghost" inset />
        </flux:tooltip>
    </div>
    
    <div class="grid grid-cols-{{ $data['columns'] }} gap-4">
        @if(isset($data['data']) && is_array($data['data']))
            @foreach ($data['data'] as $index => $render)
                <div wire:key="section-wrapper-{{ $path }}-{{ $index }}">
                    @livewire($render['type'], [
                        'data' => $render,
                        'path' => "{$path}.data.{$index}"
                    ], key("section-{$path}-{$index}"))
                </div>
            @endforeach
        @endif
    </div>

    <flux:button wire:click="addSubSection" icon="plus" class="w-full cursor-pointer">
        Agregar Subsección
    </flux:button>
</div>