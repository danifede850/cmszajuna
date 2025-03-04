<div class="space-y-4 flex flex-col gap-4">
    @if(is_array($view))
    @foreach ($view as $render)
    @livewire($render['type'], ['data' => $render])
    @endforeach
    @endif

    <flux:button icon="plus" class="container mx-auto w-full cursor-pointer"> Agregar Contenido</flux:button>
</div>