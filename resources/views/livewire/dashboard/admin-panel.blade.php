<div class="bg-gradient-to-br from-zinc-50 to-zinc-100 dark:from-zinc-900 dark:to-zinc-800 min-h-screen p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">Panel de Control</h1>
                <p class="text-zinc-500 dark:text-zinc-400 mt-1">Bienvenido al centro de gestión de su sitio web</p>
            </div>
            <div class="flex items-center gap-4">
                @if (session()->has('message'))
                    <flux:badge color="green">{{ session('message') }}</flux:badge>
                @endif
                
                @if (session()->has('error'))
                    <flux:badge color="red">{{ session('error') }}</flux:badge>
                @endif
                
                <flux:button variant="ghost" icon="arrow-path" class="relative">
                    <span class="absolute -top-1 -right-1 h-3 w-3 rounded-full bg-green-500"></span>
                    Actualizar
                </flux:button>
            </div>
        </div>
    </div>
    
    <!-- Dashboard Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Tarjetas de métricas -->
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-sm p-6 flex flex-col items-center justify-center text-center border-l-4 border-blue-500">
            <div class="rounded-full bg-blue-100 dark:bg-blue-900/30 p-3 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-zinc-900 dark:text-white">12</h3>
            <p class="text-zinc-500 dark:text-zinc-400 mt-1">Páginas</p>
        </div>
        
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-sm p-6 flex flex-col items-center justify-center text-center border-l-4 border-purple-500">
            <div class="rounded-full bg-purple-100 dark:bg-purple-900/30 p-3 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-zinc-900 dark:text-white">5</h3>
            <p class="text-zinc-500 dark:text-zinc-400 mt-1">Usuarios</p>
        </div>
        
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-sm p-6 flex flex-col items-center justify-center text-center border-l-4 border-amber-500">
            <div class="rounded-full bg-amber-100 dark:bg-amber-900/30 p-3 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-zinc-900 dark:text-white">47</h3>
            <p class="text-zinc-500 dark:text-zinc-400 mt-1">Archivos</p>
        </div>
        
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-sm p-6 flex flex-col items-center justify-center text-center border-l-4 border-green-500">
            <div class="rounded-full bg-green-100 dark:bg-green-900/30 p-3 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-zinc-900 dark:text-white">158</h3>
            <p class="text-zinc-500 dark:text-zinc-400 mt-1">Visitas hoy</p>
        </div>

        <!-- Acciones Rápidas -->
        <div class="lg:col-span-2 bg-white dark:bg-zinc-800 rounded-xl shadow-sm p-5">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4">Acciones Rápidas</h2>
            <div class="grid grid-cols-2 gap-3">
                <flux:button 
                    class="flex items-center gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition"
                    href="{{ route('dashboard.editor') }}" 
                    wire:navigate>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Editar Páginas</span>
                </flux:button>
                <flux:button 
                    class="flex items-center gap-3 p-4 bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/30 transition"
                    href="{{ route('dashboard.navbar') }}" 
                    wire:navigate>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Gestionar Navegación</span>
                </flux:button>
                <flux:button 
                    class="flex items-center gap-3 p-4 bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-300 rounded-lg hover:bg-amber-100 dark:hover:bg-amber-900/30 transition"
                    href="{{ route('dashboard.file-manager') }}" 
                    wire:navigate>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                    <span>Gestionar Archivos</span>
                </flux:button>
                <flux:button 
                    class="flex items-center gap-3 p-4 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/30 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Configuración</span>
                </flux:button>
            </div>
        </div>
        
        <!-- Información del sistema -->
        <div class="lg:col-span-2 bg-white dark:bg-zinc-800 rounded-xl shadow-sm p-5 flex flex-col h-full">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4">Información del Sistema</h2>
            <div class="space-y-4 flex-1 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-zinc-50 dark:bg-zinc-700/30 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center text-green-500 dark:text-green-400 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="text-zinc-700 dark:text-zinc-300 font-medium">Estado</span>
                        </div>
                        <flux:badge color="green">Operativo</flux:badge>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-zinc-50 dark:bg-zinc-700/30 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-500 dark:text-blue-400 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <span class="text-zinc-700 dark:text-zinc-300 font-medium">Versión</span>
                        </div>
                        <span class="text-zinc-600 dark:text-zinc-400 font-medium">1.2.0</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-zinc-50 dark:bg-zinc-700/30 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-900 flex items-center justify-center text-purple-500 dark:text-purple-400 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <span class="text-zinc-700 dark:text-zinc-300 font-medium">Actualizado</span>
                        </div>
                        <span class="text-zinc-600 dark:text-zinc-400 font-medium">Hace 3 días</span>
                    </div>
                </div>
                
                <div class="mt-4">
                    <flux:button 
                        variant="primary" 
                        size="sm" 
                        icon="cog-6-tooth" 
                        class="w-full">
                        Configuración avanzada
                    </flux:button>
                </div>
            </div>
        </div>
        
        <!-- Lista de páginas -->
        <div class="lg:col-span-2 bg-white dark:bg-zinc-800 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-700 p-5">
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Páginas Recientes</h2>
                <flux:button variant="ghost" size="sm" icon="pencil-square" href="{{ route('dashboard.editor') }}" wire:navigate></flux:button>
            </div>
            <div class="overflow-hidden">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                    <thead class="bg-zinc-50 dark:bg-zinc-700/30">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Página</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Estado</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Última edición</th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Acciones</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-zinc-800 divide-y divide-zinc-200 dark:divide-zinc-700">
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-zinc-900 dark:text-white">Inicio</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <flux:badge color="green">Publicada</flux:badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                Hace 1 día
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <flux:button variant="ghost" size="xs" icon="eye"></flux:button>
                                <flux:button variant="ghost" size="xs" icon="pencil-square"></flux:button>
                            </td>
                        </tr>
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-zinc-900 dark:text-white">Acerca de</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <flux:badge color="green">Publicada</flux:badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                Hace 35 minutos
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <flux:button variant="ghost" size="xs" icon="eye"></flux:button>
                                <flux:button variant="ghost" size="xs" icon="pencil-square"></flux:button>
                            </td>
                        </tr>
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-zinc-900 dark:text-white">Noticias</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <flux:badge color="green">Publicada</flux:badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                Ayer
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <flux:button variant="ghost" size="xs" icon="eye"></flux:button>
                                <flux:button variant="ghost" size="xs" icon="pencil-square"></flux:button>
                            </td>
                        </tr>
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-zinc-900 dark:text-white">Contacto</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <flux:badge color="green">Publicada</flux:badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                Hace 1 semana
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <flux:button variant="ghost" size="xs" icon="eye"></flux:button>
                                <flux:button variant="ghost" size="xs" icon="pencil-square"></flux:button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Actividad reciente -->
        <div class="lg:col-span-2 bg-white dark:bg-zinc-800 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-700 p-5">
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Actividad Reciente</h2>
                <flux:button variant="ghost" size="sm">Ver todo</flux:button>
            </div>
            <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                <span class="font-semibold">Ana Martínez</span> editó <span class="text-blue-600 dark:text-blue-400 font-medium">Acerca de</span>
                            </p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Hace 35 minutos</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                <span class="font-semibold">Carlos Rodríguez</span> creó <span class="text-blue-600 dark:text-blue-400 font-medium">Noticias</span>
                            </p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Ayer a las 14:32</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-purple-500 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                <span class="font-semibold">María López</span> subió <span class="text-blue-600 dark:text-blue-400 font-medium">5 archivos</span>
                            </p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Hace 2 días</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-red-500 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                <span class="font-semibold">Juan Pérez</span> eliminó <span class="text-blue-600 dark:text-blue-400 font-medium">Histórico</span>
                            </p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Hace 4 días</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Usuarios activos -->
        <div class="lg:col-span-4 bg-white dark:bg-zinc-800 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-700 p-5">
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Usuarios Activos</h2>
                <flux:button variant="ghost" size="sm">Administrar usuarios</flux:button>
            </div>
            <div class="overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-5 divide-y md:divide-y-0 md:divide-x divide-zinc-200 dark:divide-zinc-700">
                    <div class="p-6 text-center">
                        <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-700 mb-3">
                            <span class="text-xl font-semibold text-zinc-700 dark:text-zinc-200">AM</span>
                        </div>
                        <div class="font-semibold text-zinc-900 dark:text-white">Ana Martínez</div>
                        <div class="text-sm text-zinc-500 dark:text-zinc-400">Administrador</div>
                        <div class="mt-3 flex justify-center">
                            <span class="inline-flex h-2 w-2 rounded-full bg-green-500"></span>
                            <span class="ml-1.5 text-xs text-zinc-500 dark:text-zinc-400">En línea</span>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-700 mb-3">
                            <span class="text-xl font-semibold text-zinc-700 dark:text-zinc-200">CR</span>
                        </div>
                        <div class="font-semibold text-zinc-900 dark:text-white">Carlos Rodríguez</div>
                        <div class="text-sm text-zinc-500 dark:text-zinc-400">Editor</div>
                        <div class="mt-3 flex justify-center">
                            <span class="inline-flex h-2 w-2 rounded-full bg-green-500"></span>
                            <span class="ml-1.5 text-xs text-zinc-500 dark:text-zinc-400">En línea</span>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-700 mb-3">
                            <span class="text-xl font-semibold text-zinc-700 dark:text-zinc-200">ML</span>
                        </div>
                        <div class="font-semibold text-zinc-900 dark:text-white">María López</div>
                        <div class="text-sm text-zinc-500 dark:text-zinc-400">Editor</div>
                        <div class="mt-3 flex justify-center">
                            <span class="inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                            <span class="ml-1.5 text-xs text-zinc-500 dark:text-zinc-400">Hace 28 min</span>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-700 mb-3">
                            <span class="text-xl font-semibold text-zinc-700 dark:text-zinc-200">JP</span>
                        </div>
                        <div class="font-semibold text-zinc-900 dark:text-white">Juan Pérez</div>
                        <div class="text-sm text-zinc-500 dark:text-zinc-400">Editor</div>
                        <div class="mt-3 flex justify-center">
                            <span class="inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                            <span class="ml-1.5 text-xs text-zinc-500 dark:text-zinc-400">Hace 3 horas</span>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-700 mb-3">
                            <span class="text-xl font-semibold text-zinc-700 dark:text-zinc-200">LG</span>
                        </div>
                        <div class="font-semibold text-zinc-900 dark:text-white">Laura García</div>
                        <div class="text-sm text-zinc-500 dark:text-zinc-400">Autor</div>
                        <div class="mt-3 flex justify-center">
                            <span class="inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                            <span class="ml-1.5 text-xs text-zinc-500 dark:text-zinc-400">Hace 2 días</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 