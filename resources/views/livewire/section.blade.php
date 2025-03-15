<div class="container mx-auto rounded-lg border border-dashed border-zinc-700 hover:border-zinc-500 p-4 space-y-4 col-span-{{ $data['colspan'] ? $data['colspan'] : 1 }}">
    <flux:heading>{{ $data['type'] }}</flux:heading>
    
    {{-- Subsecciones --}}
    <div class="pl-4 gap-4 grid grid-cols-{{ $data['columns'] ? $data['columns'] : 1 }}">
        @foreach ($data['data'] ?? [] as $subsection)
            @livewire('section', 
                ['data' => $subsection],
                key('section-' . $subsection['id'])
            )
        @endforeach
    </div>

    <flux:button 
        wire:click="addSubSection"
        wire:loading.attr="disabled"
        icon="plus" 
        class="w-full cursor-pointer">
        Agregar Subsección
    </flux:button>
</div>