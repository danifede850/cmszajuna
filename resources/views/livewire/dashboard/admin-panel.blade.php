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
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Resumen del sitio - Card grande -->
        <div class="lg:col-span-8 bg-zinc-800 dark:bg-zinc-800/90 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between p-4 px-5">
                <h2 class="text-xl font-semibold text-white dark:text-white">Estado del Sitio</h2>
                <button type="button" class="text-gray-400 dark:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                    </svg>
                </button>
            </div>
            
            <div class="grid grid-cols-3 border-t border-zinc-700/50">
                <div class="p-10 text-center border-r border-zinc-700/50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-3 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <div class="text-4xl font-bold text-white mb-2">12</div>
                    <div class="text-gray-400">Páginas</div>
                </div>
                
                <div class="p-10 text-center border-r border-zinc-700/50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-3 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <div class="text-4xl font-bold text-white mb-2">5</div>
                    <div class="text-gray-400">Usuarios</div>
                </div>
                
                <div class="p-10 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-3 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                    </svg>
                    <div class="text-4xl font-bold text-white mb-2">47</div>
                    <div class="text-gray-400">Archivos</div>
                </div>
            </div>
        </div>
        
        <!-- Información del sistema y acciones rápidas -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Info del sistema -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-sm p-5">
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4">Información del Sistema</h2>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center text-green-500 dark:text-green-400 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="text-zinc-700 dark:text-zinc-300">Estado</span>
                        </div>
                        <flux:badge color="green">Operativo</flux:badge>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-500 dark:text-blue-400 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <span class="text-zinc-700 dark:text-zinc-300">Versión</span>
                        </div>
                        <span class="text-zinc-600 dark:text-zinc-400">1.2.0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-900 flex items-center justify-center text-purple-500 dark:text-purple-400 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <span class="text-zinc-700 dark:text-zinc-300">Actualizado</span>
                        </div>
                        <span class="text-zinc-600 dark:text-zinc-400">Hace 3 días</span>
                    </div>
                </div>
            </div>
            
            <!-- Acciones rápidas -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-sm p-5">
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4">Acciones Rápidas</h2>
                <div class="grid grid-cols-2 gap-3">
                    <flux:button variant="ghost" icon="pencil-square" href="{{ route('dashboard.editor') }}" wire:navigate class="justify-start">
                        <span class="truncate">Editar Páginas</span>
                    </flux:button>
                    <flux:button variant="ghost" icon="bars-3" href="{{ route('dashboard.navbar') }}" wire:navigate class="justify-start">
                        <span class="truncate">Gestionar Navegación</span>
                    </flux:button>
                    <flux:button variant="ghost" icon="folder" href="{{ route('dashboard.file-manager') }}" wire:navigate class="justify-start">
                        <span class="truncate">Archivos</span>
                    </flux:button>
                    <flux:button variant="ghost" icon="cog-6-tooth" class="justify-start">
                        <span class="truncate">Configuración</span>
                    </flux:button>
                </div>
            </div>
        </div>
        
        <!-- Actividad reciente -->
        <div class="lg:col-span-8 bg-white dark:bg-zinc-800 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-700 p-5">
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Actividad Reciente</h2>
                <flux:button variant="ghost" size="sm">Ver todo</flux:button>
            </div>
            <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                    <div class="flex">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                <span class="font-semibold">Ana Martínez</span> ha editado la página <span class="text-blue-600 dark:text-blue-400 font-medium">Acerca de</span>
                            </p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Hace 35 minutos</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                    <div class="flex">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                <span class="font-semibold">Carlos Rodríguez</span> ha creado una nueva página <span class="text-blue-600 dark:text-blue-400 font-medium">Noticias</span>
                            </p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Ayer a las 14:32</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                    <div class="flex">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-purple-500 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                <span class="font-semibold">María López</span> ha subido <span class="text-blue-600 dark:text-blue-400 font-medium">5 nuevos archivos</span> al gestor de archivos
                            </p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Hace 2 días</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                    <div class="flex">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-red-500 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                <span class="font-semibold">Juan Pérez</span> ha eliminado la página <span class="text-blue-600 dark:text-blue-400 font-medium">Histórico</span>
                            </p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Hace 4 días</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Páginas recientes y Usuarios activos -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Páginas recientes -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-700 p-5">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Páginas Recientes</h2>
                    <flux:button variant="ghost" size="sm" icon="pencil-square" href="{{ route('dashboard.editor') }}" wire:navigate></flux:button>
                </div>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                        <div class="flex items-center">
                            <span class="h-2 w-2 bg-green-500 rounded-full mr-3"></span>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-medium text-zinc-900 dark:text-white truncate">Inicio</h3>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Hace 1 día</p>
                            </div>
                            <flux:button variant="ghost" size="xs" icon="eye"></flux:button>
                        </div>
                    </div>
                    <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                        <div class="flex items-center">
                            <span class="h-2 w-2 bg-green-500 rounded-full mr-3"></span>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-medium text-zinc-900 dark:text-white truncate">Acerca de</h3>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Hace 35 minutos</p>
                            </div>
                            <flux:button variant="ghost" size="xs" icon="eye"></flux:button>
                        </div>
                    </div>
                    <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                        <div class="flex items-center">
                            <span class="h-2 w-2 bg-green-500 rounded-full mr-3"></span>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-medium text-zinc-900 dark:text-white truncate">Noticias</h3>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Creada ayer</p>
                            </div>
                            <flux:button variant="ghost" size="xs" icon="eye"></flux:button>
                        </div>
                    </div>
                    <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                        <div class="flex items-center">
                            <span class="h-2 w-2 bg-green-500 rounded-full mr-3"></span>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-medium text-zinc-900 dark:text-white truncate">Contacto</h3>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Hace 1 semana</p>
                            </div>
                            <flux:button variant="ghost" size="xs" icon="eye"></flux:button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Usuarios activos -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-700 p-5">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Usuarios Activos</h2>
                    <div class="flex -space-x-2">
                        <div class="h-8 w-8 rounded-full bg-purple-100 dark:bg-purple-900 flex items-center justify-center text-sm font-medium text-purple-800 dark:text-purple-200 border-2 border-white dark:border-zinc-800">AM</div>
                        <div class="h-8 w-8 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-sm font-medium text-blue-800 dark:text-blue-200 border-2 border-white dark:border-zinc-800">CR</div>
                        <div class="h-8 w-8 rounded-full bg-amber-100 dark:bg-amber-900 flex items-center justify-center text-sm font-medium text-amber-800 dark:text-amber-200 border-2 border-white dark:border-zinc-800">ML</div>
                        <div class="h-8 w-8 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center text-sm font-medium text-red-800 dark:text-red-200 border-2 border-white dark:border-zinc-800">JP</div>
                        <div class="h-8 w-8 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center text-sm font-medium text-green-800 dark:text-green-200 border-2 border-white dark:border-zinc-800">LG</div>
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex flex-col space-y-2">
                        <div class="flex items-center space-x-2">
                            <div class="h-2 w-2 rounded-full bg-green-500"></div>
                            <span class="text-xs text-zinc-500 dark:text-zinc-400">2 conectados ahora</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="h-2 w-2 rounded-full bg-gray-300 dark:bg-gray-600"></div>
                            <span class="text-xs text-zinc-500 dark:text-zinc-400">3 desconectados</span>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                        <flux:button variant="ghost" size="sm" class="w-full">
                            Ver todos los usuarios
                        </flux:button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 