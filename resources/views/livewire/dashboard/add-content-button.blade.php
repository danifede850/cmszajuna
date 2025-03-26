<div class="flex justify-center col-span-full">
        <flux:modal.trigger name="add-content-{{ $parentId }}">
            <flux:button icon="plus">Agregar contenido</flux:button>
        </flux:modal.trigger>
        <flux:modal name="add-content-{{ $parentId }}" variant="flyout">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Agregar contenido</flux:heading>
                    <flux:text class="mt-2">Selecciona el tipo de contenido que deseas agregar.</flux:text>
                </div>
                <flux:separator />
                <div class="grid grid-cols-2 gap-4">
                    @foreach ($content as $item)
                    <flux:button wire:click="addContent('{{ $item['type'] }}')" icon="{{ $item['icon'] }}" class="size-full">{{ $item['label'] }}</flux:button>
                    @endforeach
                </div>
            </div>
        </flux:modal>
    </div>