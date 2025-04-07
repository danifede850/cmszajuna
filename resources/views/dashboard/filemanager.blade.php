<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="mb-4 border-b border-gray-200 pb-4 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ __('Gestor de archivos') }}</h2>
        </div>
        
        <div class="w-full">
            <livewire:file-manager :disk="$disk ?? 'public'" :directory="$directory ?? ''" />
        </div>
    </div>
</x-layouts.app> 