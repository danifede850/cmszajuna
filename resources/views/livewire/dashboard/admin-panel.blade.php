<div class="container mx-auto p-6 space-y-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Panel de administración -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Header con título -->
            <div class="flex justify-between items-center">
                <flux:heading size="xl">Panel de Administración</flux:heading>
                
                @if (session()->has('message'))
                    <flux:badge color="green">{{ session('message') }}</flux:badge>
                @endif
                
                @if (session()->has('error'))
                    <flux:badge color="red">{{ session('error') }}</flux:badge>
                @endif
            </div>
            
            <!-- Contenido principal -->
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-6">
                <flux:heading size="lg">Bienvenido al Panel de Administración</flux:heading>
                <p class="mt-4 text-gray-600 dark:text-zinc-400">
                    Seleccione una opción del menú lateral para comenzar a gestionar su sitio.
                </p>
            </div>
        </div>
        
        <!-- Panel lateral de información -->
        <div class="space-y-6">
            <!-- Estado del sistema -->
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-6">
                <flux:heading size="lg">Estado del Sistema</flux:heading>
                <div class="mt-4 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 dark:text-zinc-400">Versión:</span>
                        <flux:badge color="blue">1.0.0</flux:badge>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 dark:text-zinc-400">Estado:</span>
                        <flux:badge color="green">Activo</flux:badge>
                    </div>
                </div>
            </div>
            
            <!-- Enlaces rápidos -->
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow p-6">
                <flux:heading size="lg">Enlaces Rápidos</flux:heading>
                <div class="mt-4 space-y-2">
                    <flux:button href="{{ route('dashboard.editor') }}" variant="ghost" class="w-full" wire:navigate>
                        Editor de Páginas
                    </flux:button>
                    <flux:button href="{{ route('dashboard.navbar') }}" variant="ghost" class="w-full" wire:navigate>
                        Gestor de Navegación
                    </flux:button>
                    <flux:button href="{{ route('dashboard.file-manager') }}" variant="ghost" class="w-full" wire:navigate>
                        Gestor de Archivos
                    </flux:button>
                </div>
            </div>
        </div>
    </div>
</div> 