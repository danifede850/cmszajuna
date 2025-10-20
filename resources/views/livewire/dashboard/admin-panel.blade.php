<div class="bg-gradient-to-br from-zinc-50 to-zinc-100 dark:from-zinc-900 dark:to-zinc-800 min-h-screen">
    <!-- Header -->
    <div class="p-3">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">Panel de Control</h1>
                <p class="text-zinc-500 dark:text-zinc-400 mt-1">Bienvenido al centro de gestión de su sitio web</p>
            </div>
            <div>
                @if (session()->has('message') || session()->has('error'))
                <div class="mb-2">
                    @if (session()->has('message'))
                        <flux:badge color="green">{{ session('message') }}</flux:badge>
                    @endif
                    
                    @if (session()->has('error'))
                        <flux:badge color="red">{{ session('error') }}</flux:badge>
                    @endif
                </div>
                @endif
                
             
            </div>
        </div>
    </div>
    
    <!-- Dashboard Grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 p-2">
        <!-- Columna Izquierda - Métricas e Información -->
        <div class="md:col-span-3 space-y-3">
            <!-- Tarjetas de métricas -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl">
                <div class="p-3">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Métricas</h2>
                </div>
                
                <!-- Páginas -->
                <div class="p-4">
                    <div class="flex items-center">
                        <div class="rounded-full bg-blue-100 dark:bg-blue-900/30 p-3 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="w-full">
                            <div class="text-sm text-zinc-500 dark:text-zinc-400">Páginas en Menú</div>
                            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $pagesCount }}</div>
                            <div class="flex items-center justify-between mt-2 text-xs">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                    <span class="text-green-600 dark:text-green-400 font-medium">{{ $publishedPagesCount }} Publicadas</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-orange-400 rounded-full mr-2"></div>
                                    <span class="text-orange-600 dark:text-orange-400 font-medium">{{ $draftPagesCount }} Borradores</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Usuarios -->
                <div class="p-4">
                    <div class="flex items-center">
                        <div class="rounded-full bg-purple-100 dark:bg-purple-900/30 p-3 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm text-zinc-500 dark:text-zinc-400">Usuarios</div>
                            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $usersCount }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Archivos -->
                <div class="p-4">
                    <div class="flex items-center">
                        <div class="rounded-full bg-amber-100 dark:bg-amber-900/30 p-3 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm text-zinc-500 dark:text-zinc-400">Archivos</div>
                            <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $filesCount }}</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Información del sistema -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl">
                <div class="p-3">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Información del Sistema</h2>
                </div>
                <!-- Estado -->
                <div class="p-3">
                    <div class="flex justify-between items-center">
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
                </div>
                <!-- Versión -->
                <div class="p-3">
                    <div class="flex justify-between items-center">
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
                </div>
                <!-- Actualizado -->
                <div class="p-3">
                    <div class="flex justify-between items-center">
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
            </div>
            
            <!-- Usuarios activos (compacto) -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl overflow-hidden">
                <div class="flex items-center justify-between p-3">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Usuarios Activos</h2>
                    <flux:button variant="ghost" size="sm" href="{{ route('settings.users') }}" wire:navigate>Administrar</flux:button>
                </div>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($users as $user)
                    <div class="p-3 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="h-8 w-8 flex items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-700">
                                    <span class="text-sm font-semibold text-zinc-700 dark:text-zinc-200">{{ $user['initials'] }}</span>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-zinc-900 dark:text-white">{{ $user['name'] }}</div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $user['role'] }}</div>
                                </div>
                            </div>
                            <div>
                                @if($user['isOnline'])
                                    <span class="inline-flex h-2 w-2 rounded-full bg-green-500"></span>
                                @else
                                    <span class="inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center">
                        <p class="text-zinc-500 dark:text-zinc-400">No hay usuarios registrados</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Columna Central - Contenido principal -->
        <div class="md:col-span-6 space-y-3">
            <!-- Acciones Rápidas -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl">
                <div class="p-3">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Acciones Rápidas</h2>
                </div>
                <div class="p-3 grid grid-cols-2 gap-3">
                    <flux:button 
                        class="flex items-center gap-3 pr-[17px] p-3 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition"
                        href="{{ route('dashboard.editor') }}" 
                        wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Editar Páginas</span>
                    </flux:button>
                    <flux:button 
                        class="flex items-center gap-3 pr-[17px] p-3 bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/30 transition"
                        href="{{ route('dashboard.navbar') }}" 
                        wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Gestionar Navegación</span>
                    </flux:button>
                    <flux:button 
                        class="flex items-center gap-3 pr-[17px] p-3 bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-300 rounded-lg hover:bg-amber-100 dark:hover:bg-amber-900/30 transition col-span-2"
                        href="{{ route('dashboard.file-manager') }}" 
                        wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        <span>Gestionar Archivos</span>
                    </flux:button>
                </div>
            </div>
            
            <!-- Lista de páginas -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl overflow-hidden">
                <div class="flex items-center justify-between p-3">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Páginas del Menú</h2>
                    <div class="flex items-center space-x-2">
                        <flux:button variant="ghost" size="sm" icon="plus" href="{{ route('dashboard.editor') }}" wire:navigate>Nueva página</flux:button>
                        <flux:button variant="ghost" size="sm" icon="menu" href="{{ route('dashboard.navbar') }}" wire:navigate>Gestionar Menú</flux:button>
                    </div>
                </div>
                
                
                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                        <thead class="bg-zinc-50 dark:bg-zinc-700/30">
                            <tr>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Página</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Estado</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Última edición</th>
                                <th scope="col" class="relative px-4 py-2">
                                    <span class="sr-only">Acciones</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-zinc-800 divide-y divide-zinc-200 dark:divide-zinc-700">
                            @forelse($recentPages as $page)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-sm font-medium text-zinc-900 dark:text-white">
                                        {{ $page['name'] }}
                                        @if($page['is_homepage'])
                                            <span class="ml-2 text-xs text-blue-500">(Inicio)</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <flux:badge color="{{ $page['status'] === 'Publicada' ? 'green' : 'orange' }}">{{ $page['status'] }}</flux:badge>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ $page['updated_at']->diffForHumans() }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-1">
                                        <flux:button variant="ghost" size="xs" icon="eye" href="{{ $page['route'] }}" target="_blank"></flux:button>
                                        <flux:button variant="ghost" size="xs" icon="pencil-square" href="{{ route('dashboard.editor', ['page' => $page['id']]) }}" wire:navigate></flux:button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-3 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                    No hay páginas en el menú de navegación
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Carpetas principales -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl">
                <div class="p-3">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Carpetas principales</h2>
                </div>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($folderStructure['top'] as $folder)
                    <div class="p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="rounded-md bg-amber-100 dark:bg-amber-900/30 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-zinc-900 dark:text-white">{{ $folder['name'] }}</div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $folder['files_count'] }} archivos</div>
                                </div>
                            </div>
                            <flux:button
                                variant="ghost"
                                size="xs"
                                icon="folder"
                                href="{{ route('dashboard.file-manager', ['path' => $folder['path']]) }}"
                                wire:navigate>
                            </flux:button>
                        </div>
                        <div class="mt-2">
                            <div class="relative pt-1">
                                <div class="overflow-hidden h-2 text-xs flex rounded bg-zinc-200 dark:bg-zinc-600">
                                    <div style="width: {{ $folder['percent'] }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-amber-500 dark:bg-amber-600"></div>
                                </div>
                                <div class="flex items-center justify-between mt-1">
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Uso: {{ $folder['percent'] }}%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center">
                        <p class="text-zinc-500 dark:text-zinc-400">No hay carpetas con archivos</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Columna Derecha - Archivos y actividad -->
        <div class="md:col-span-3 space-y-3">
            <!-- Archivos recientes -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl overflow-hidden">
                <div class="flex items-center justify-between p-3">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Archivos Recientes</h2>
                    <flux:button variant="ghost" size="sm" href="{{ route('dashboard.file-manager') }}" wire:navigate>Ver todo</flux:button>
                </div>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($recentFiles as $file)
                    <div class="p-3 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 mr-3">
                                <div class="h-8 w-8 rounded-full 
                                    @if($file['type'] == 'image') bg-blue-500
                                    @elseif($file['type'] == 'document') bg-amber-500
                                    @elseif($file['type'] == 'video') bg-green-500
                                    @elseif($file['type'] == 'audio') bg-purple-500
                                    @else bg-zinc-500
                                    @endif 
                                    flex items-center justify-center text-white">
                                    
                                    @if($file['type'] == 'image')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    @elseif($file['type'] == 'document')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    @elseif($file['type'] == 'video')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    @elseif($file['type'] == 'audio')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                    </svg>
                                    @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                                    </svg>
                                    @endif
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-zinc-900 dark:text-white truncate">
                                    <a href="{{ $file['url'] }}" target="_blank" class="hover:underline">
                                        {{ $file['name'] }}
                                    </a>
                                </p>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 flex items-center">
                                    <span class="mr-2">{{ $file['size'] }}</span>
                                    <span>•</span>
                                    <span class="ml-2">{{ $file['last_modified_human'] }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center">
                        <p class="text-zinc-500 dark:text-zinc-400">No hay archivos subidos aún</p>
                    </div>
                    @endforelse
                </div>
                <div class="p-2">
                    <flux:button 
                        variant="primary" 
                        size="sm" 
                        class="w-full"
                        href="{{ route('dashboard.file-manager', ['upload' => true]) }}" 
                        wire:navigate>
                        Subir nuevo archivo
                    </flux:button>
                </div>
            </div>
            
            <!-- Historial de cambios -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl overflow-hidden">
                <div class="flex items-center justify-between p-3">
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">Historial de Cambios</h2>
                    <flux:button variant="ghost" size="sm" href="{{ route('dashboard.activity-history') }}" wire:navigate>Ver todo</flux:button>
                </div>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($pageActivities as $activity)
                    <div class="p-3 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mr-3">
                                <div class="h-8 w-8 flex items-center justify-center rounded-full 
                                    bg-{{ $activity['user']['color'] }}-100 
                                    dark:bg-{{ $activity['user']['color'] }}-800 
                                    text-{{ $activity['user']['color'] }}-600 
                                    dark:text-{{ $activity['user']['color'] }}-300">
                                    <span class="text-sm font-semibold">{{ $activity['user']['initials'] }}</span>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                    <span class="hover:underline">{{ $activity['page']['name'] }}</span>
                                    <span class="text-xs text-zinc-500 dark:text-zinc-400 ml-2">{{ $activity['time_ago'] }}</span>
                                </p>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                    <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $activity['user']['name'] }}</span> 
                                    
                                    @if(in_array($activity['action_type'], ['element_added', 'element_edited', 'element_deleted', 'element_moved', 'element_copied']))
                                        {{-- Actividades granulares - mostrar descripción completa --}}
                                        <span class="text-zinc-700 dark:text-zinc-300">{{ $activity['description'] }}</span>
                                    @elseif($activity['action_type'] == 'status_changed' || $activity['action_type'] == 'page_updated')
                                        {{-- Cambios de estado o actualizaciones de página --}}
                                        <span class="text-zinc-700 dark:text-zinc-300">{{ $activity['description'] }}</span>
                                    @else
                                        {{-- Actividades tradicionales --}}
                                        {{ $activity['action_text'] }} 
                                        @if(!empty($activity['section_name']))
                                        sección 
                                        <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 px-1.5 py-0.5 rounded font-mono text-xs">
                                            {{ $activity['section_name'] }}
                                        </span>
                                        @else
                                        la página
                                        @endif
                                    @endif
                                </p>
                                
                                <!-- Mostrar componentes específicos modificados o agregados -->
                                @if(!empty($activity['components_details']) && count($activity['components_details']) > 0)
                                <div class="mt-2 border-l-2 border-zinc-200 dark:border-zinc-700 pl-2">
                                    <p class="text-xs font-medium text-zinc-600 dark:text-zinc-400">
                                        Cambios realizados:
                                    </p>
                                    <div class="mt-1">
                                        @foreach($activity['components_details'] as $index => $componentDetail)
                                            @if($index < 3)
                                            <div class="flex items-start text-xs mb-1">
                                                <span class="inline-block w-2 h-2 mt-1 mr-1 rounded-full
                                                    @if($componentDetail['type'] == 'Sección') bg-emerald-500
                                                    @elseif($componentDetail['type'] == 'Texto') bg-purple-500
                                                    @elseif($componentDetail['type'] == 'Imagen') bg-amber-500
                                                    @elseif($componentDetail['type'] == 'Video') bg-green-500
                                                    @elseif($componentDetail['type'] == 'Formulario') bg-indigo-500
                                                    @elseif($componentDetail['type'] == 'Mapa') bg-blue-500
                                                    @elseif($componentDetail['type'] == 'Galería') bg-red-500
                                                    @else bg-zinc-500
                                                    @endif">
                                                </span>
                                                <span class="
                                                    @if($componentDetail['type'] == 'Sección') text-emerald-600 dark:text-emerald-400
                                                    @elseif($componentDetail['type'] == 'Texto') text-purple-600 dark:text-purple-400
                                                    @elseif($componentDetail['type'] == 'Imagen') text-amber-600 dark:text-amber-400
                                                    @elseif($componentDetail['type'] == 'Video') text-green-600 dark:text-green-400
                                                    @elseif($componentDetail['type'] == 'Formulario') text-indigo-600 dark:text-indigo-400
                                                    @elseif($componentDetail['type'] == 'Mapa') text-blue-600 dark:text-blue-400
                                                    @elseif($componentDetail['type'] == 'Galería') text-red-600 dark:text-red-400
                                                    @else text-zinc-600 dark:text-zinc-400
                                                    @endif
                                                    font-medium">
                                                    {{ $componentDetail['type'] }}
                                                </span>
                                                <span class="
                                                    @if($componentDetail['action'] == 'agregado' || $componentDetail['action'] == 'agregada') text-emerald-600 dark:text-emerald-400
                                                    @elseif($componentDetail['action'] == 'eliminado' || $componentDetail['action'] == 'eliminada') text-red-600 dark:text-red-400
                                                    @else text-blue-600 dark:text-blue-400
                                                    @endif
                                                    font-medium ml-1">
                                                    {{ $componentDetail['action'] }}
                                                </span>
                                                @if($componentDetail['type'] != 'Sección')
                                                <span class="text-zinc-500 dark:text-zinc-400 ml-1">
                                                    (posición {{ $componentDetail['position'] }})
                                                </span>
                                                @endif
                                                <span class="text-zinc-700 dark:text-zinc-300 ml-1">
                                                    {{ $componentDetail['details'] }}
                                                </span>
                                            </div>
                                            @endif
                                        @endforeach
                                        @if(count($activity['components_details']) > 3)
                                            <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                                + {{ count($activity['components_details']) - 3 }} cambios más
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center">
                        <p class="text-zinc-500 dark:text-zinc-400">No hay actividad reciente</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div> 