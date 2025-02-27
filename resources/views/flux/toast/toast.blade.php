@props([
    'type' => 'info',
    'title' => null,
    'description' => null,
    'icon' => null,
    'dismissible' => true,
])

<div {{ $attributes->class([
    'group/toast relative flex w-full max-w-sm items-start gap-3 rounded-lg border p-4 shadow-lg',
    'bg-white dark:bg-zinc-900' => $type === 'info',
    'bg-red-50 dark:bg-red-950' => $type === 'error',
    'bg-green-50 dark:bg-green-950' => $type === 'success',
    'bg-yellow-50 dark:bg-yellow-950' => $type === 'warning',
]) }}>
    @if ($icon)
        <div @class([
            'flex-none rounded-full p-1',
            'text-zinc-500 dark:text-zinc-400' => $type === 'info',
            'text-red-500 dark:text-red-400' => $type === 'error', 
            'text-green-500 dark:text-green-400' => $type === 'success',
            'text-yellow-500 dark:text-yellow-400' => $type === 'warning',
        ])>
            <flux:icon :name="$icon" class="size-4" />
        </div>
    @endif

    <div class="flex-1">
        @if ($title)
            <div @class([
                'text-sm font-medium',
                'text-zinc-900 dark:text-white' => $type === 'info',
                'text-red-900 dark:text-red-100' => $type === 'error',
                'text-green-900 dark:text-green-100' => $type === 'success', 
                'text-yellow-900 dark:text-yellow-100' => $type === 'warning',
            ])>
                {{ $title }}
            </div>
        @endif

        @if ($description)
            <div @class([
                'mt-1 text-sm',
                'text-zinc-600 dark:text-zinc-400' => $type === 'info',
                'text-red-600 dark:text-red-400' => $type === 'error',
                'text-green-600 dark:text-green-400' => $type === 'success',
                'text-yellow-600 dark:text-yellow-400' => $type === 'warning',
            ])>
                {{ $description }}
            </div>
        @endif

        {{ $slot }}
    </div>

    @if ($dismissible)
        <button type="button" class="flex-none opacity-0 group-hover/toast:opacity-100">
            <flux:icon name="x-mark" class="size-4 text-zinc-400 hover:text-zinc-900 dark:text-zinc-600 dark:hover:text-white" />
        </button>
    @endif
</div>
