<div class="space-y-4 flex flex-col gap-4">
    @if(is_array($view))
        @foreach ($view as $index => $render)
            <div wire:key="section-wrapper-{{ $index }}">
                @livewire($render['type'], [
                    'data' => $render,
                    'wire:key' => "section-{$index}"
                ], key("section-{$index}"))
            </div>
        @endforeach
    @endif

    <flux:button wire:click="addSection" icon="plus" class="container mx-auto w-full cursor-pointer">
        Agregar Sección
    </flux:button>

</div>