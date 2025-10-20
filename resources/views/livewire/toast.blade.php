<div 
    x-data="{ 
        visible: @entangle('show'),
        duration: @entangle('duration'),
        init() {
            this.$watch('visible', value => {
                if (value === true && this.duration > 0) {
                    setTimeout(() => {
                        this.visible = false;
                    }, this.duration);
                }
            });
        },
        close() {
            this.visible = false;
        }
    }" 
    x-show="visible"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-2"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 transform translate-y-0"
    x-transition:leave-end="opacity-0 transform translate-y-2"
    @class([
        'fixed m-4 max-w-sm p-2 rounded-xl shadow-lg bg-white border border-zinc-200 border-b-zinc-300/80 dark:bg-zinc-700 dark:border-zinc-600',
        'top-0 right-0' => $position === 'top-right',
        'top-0 left-0' => $position === 'top-left',
        'bottom-0 right-0' => $position === 'bottom-right' || !$position,
        'bottom-0 left-0' => $position === 'bottom-left',
    ])
    style="z-index: 999999 !important;"
    style="display: none;"
>
    <div class="flex items-center justify-between font-medium text-sm text-zinc-800 dark:text-white gap-2">
        @if($variant === 'success')
            <flux:icon name="check-circle" size="sm" class="text-green-500" />
        @elseif($variant === 'error')
            <flux:icon name="x-circle" size="sm" class="text-red-500" />
        @elseif($variant === 'warning')
            <flux:icon name="exclamation-triangle" size="sm" class="text-yellow-500" />
        @elseif($variant === 'info')
            <flux:icon name="information-circle" size="sm" class="text-blue-500" />
        @else
            <flux:icon name="check-circle" size="sm" class="text-green-500" />
        @endif
        
        <div class="flex flex-col gap-1 flex-grow">
            @if($heading)
                <span class="text-accent">{{ $heading }}</span>
            @endif
            <span class="text-zinc-500 dark:text-zinc-400">{{ $text }}</span>
        </div>
        
        <flux:button @click="close()" icon="x-mark" variant="ghost" size="sm" />
    </div>
</div>