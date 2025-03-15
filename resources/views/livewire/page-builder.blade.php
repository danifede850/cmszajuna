<div class="space-y-4 flex flex-col gap-4 overflow-y-auto max-h-[calc(100vh-10rem)]">
   
    <br>
    <!-- {{ json_encode($pageData) }} -->

    @foreach ($sections as $index => $section)
        @livewire($section['type'], [
            'data' => $section
        ], key('section-' . $index))
    @endforeach

    <flux:button wire:click="addSection" icon="plus" class="container mx-auto w-full cursor-pointer">
        Agregar Sección
    </flux:button>
</div>