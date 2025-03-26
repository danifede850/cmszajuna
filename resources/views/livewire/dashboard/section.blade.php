<div class="grid grid-cols-{{ $item['columns'] ?? 1 }} gap-4 border rounded-lg border-dashed border-zinc-700 hover:border-zinc-500 p-4 col-span-{{ $item['colspan'] ?? '' }}">
    <div class="col-span-full flex justify-between items-center">
        <flux:heading class="capitalize">{{ $item['type'] }}</flux:heading>
        <div class="flex gap-2">
            <flux:button icon="pencil" />
            <flux:button icon="trash" />
        </div>
    </div>
    @foreach ($item['data'] as $item)
        @livewire('dashboard.' . $item['type'], ['item' => $item], key($item['id']))
    @endforeach
    <div class="col-span-full">
        <livewire:dashboard.add-content-button :parentId="$item['id']" />
    </div>
</div>