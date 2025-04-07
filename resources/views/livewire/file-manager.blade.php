<div class="bg-white dark:bg-zinc-800 rounded-lg shadow-sm" x-data="{
    showCreateDirectoryModal: false,
    showRenameModal: false,
    showDeleteConfirmation: false,
    uploadingFiles: false,
    previewUrl: null,
    selectedItems: [],
    selectAll: false,
    get hasSelection() {
        return this.selectedItems.length > 0;
    }
}">
    <!-- Cabecera y selector de disco -->
    <div class="p-4 border-b border-zinc-200 dark:border-zinc-700">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-zinc-900 dark:text-zinc-100">Gestor de Archivos</h2>
            <div class="flex gap-2">
                <select wire:model.live="disk" wire:change="changeDisk" class="rounded-lg border-zinc-300 dark:border-zinc-600 shadow-sm bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    @foreach($disks as $diskOption)
                        <option value="{{ $diskOption }}">{{ ucfirst($diskOption) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Mensajes de éxito o error -->
        @if($successMessage)
            <div class="bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-300 p-3 rounded-lg mb-4 flex justify-between items-center" x-init="setTimeout(() => $wire.set('successMessage', null), 3000)">
                <span>{{ $successMessage }}</span>
                <button wire:click="$set('successMessage', null)" class="text-green-700 dark:text-green-400 hover:text-green-900 dark:hover:text-green-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif

        @if($errorMessage)
            <div class="bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-300 p-3 rounded-lg mb-4 flex justify-between items-center">
                <span>{{ $errorMessage }}</span>
                <button wire:click="$set('errorMessage', null)" class="text-red-700 dark:text-red-400 hover:text-red-900 dark:hover:text-red-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Navegación de rutas -->
        <nav class="flex items-center text-sm" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-1">
                <li>
                    <button wire:click="navigateToDirectory('')" class="text-zinc-500 dark:text-zinc-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </button>
                </li>
                @foreach($breadcrumbs as $breadcrumb)
                    <li class="flex items-center">
                        <svg class="w-4 h-4 text-zinc-400 dark:text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <button wire:click="navigateToDirectory('{{ $breadcrumb['path'] }}')" class="text-zinc-500 dark:text-zinc-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors ml-1">
                            {{ $breadcrumb['name'] }}
                        </button>
                    </li>
                @endforeach
            </ol>
        </nav>
    </div>

    <!-- Acciones -->
    <div class="p-4 border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="flex gap-2 flex-wrap">
            <!-- Acciones masivas -->
            <div x-show="hasSelection" x-cloak class="flex gap-2 mr-4 items-center">
                <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                    <span x-text="selectedItems.length"></span> elementos seleccionados
                </span>
                <flux:button @click="$flux.modal('move-selected').show(); $wire.prepareMove(selectedItems)" variant="ghost" color="primary" size="sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    Mover
                </flux:button>
                <flux:button @click="$flux.modal('delete-selected').show()" variant="ghost" color="danger" size="sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m4-10l-1 1m-3-1l-1 1m-4-1l-1 1m-1 5h14"></path>
                    </svg>
                    Eliminar
                </flux:button>
                <flux:button @click="selectedItems = []" variant="ghost" color="neutral" size="sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cancelar
                </flux:button>
            </div>

            <!-- Subir archivos -->
            <label 
                x-data="{ 
                    uploading: false,
                    startUpload() {
                        this.uploading = true;
                        $wire.uploadFiles().then(() => {
                            this.uploading = false;
                        });
                    },
                    cancelUpload() {
                        this.uploading = false;
                    }
                }"
                :class="{'bg-blue-600 dark:bg-blue-700': uploading, 'bg-blue-500 dark:bg-blue-600 hover:bg-blue-600 dark:hover:bg-blue-700': !uploading}" 
                class="cursor-pointer inline-flex items-center rounded-lg px-3 py-2 text-sm text-white transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-zinc-800"
            >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                <span x-text="uploading ? 'Subiendo...' : 'Subir archivos'"></span>
                <input 
                    type="file" 
                    wire:model.live="uploadedFiles" 
                    class="sr-only" 
                    multiple 
                    @click="cancelUpload()"
                    @change="$event.target.files.length ? startUpload() : cancelUpload()"
                >
            </label>

            <!-- Crear directorio -->
            <flux:button 
                x-on:click="$flux.modal('create-directory').show()" 
                color="success">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                </svg>
                <span>Crear directorio</span>
            </flux:button>

            <!-- Volver atrás -->
            @if($parentDirectory !== null)
                <flux:button 
                    wire:click="navigateUp" 
                    color="neutral">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
                    </svg>
                    <span>Volver atrás</span>
                </flux:button>
            @endif
        </div>
    </div>

    <!-- Lista de archivos -->
    <div class="p-4 overflow-x-auto">
        <table class="min-w-full border-separate border-spacing-0" x-ref="fileTable">
            <thead class="bg-zinc-50 dark:bg-zinc-900">
                <tr>
                    <th scope="col" class="sticky top-0 z-10 border-b border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 bg-opacity-75 dark:bg-opacity-75 py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-100 backdrop-blur backdrop-filter w-10">
                        <div class="flex items-center">
                            <input 
                                type="checkbox" 
                                class="h-4 w-4 rounded border-zinc-300 text-blue-600 focus:ring-blue-600 dark:border-zinc-700 dark:bg-zinc-900"
                                @click="
                                    selectAll = !selectAll;
                                    if (selectAll) {
                                        selectedItems = Array.from($refs.fileTable.querySelectorAll('input[x-ref=fileCheckboxes]')).map(el => el.value);
                                    } else {
                                        selectedItems = [];
                                    }
                                "
                                :checked="selectAll"
                            >
                        </div>
                    </th>
                    <th scope="col" class="sticky top-0 z-10 border-b border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 bg-opacity-75 dark:bg-opacity-75 py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-100 backdrop-blur backdrop-filter sm:pl-6 lg:pl-8">
                        <button wire:click="sortBy('name')" class="flex items-center gap-1 group">
                            Nombre
                            <span class="inline-flex">
                                @if($sortField === 'name')
                                    @if($sortDirection === 'asc')
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    @endif
                                @else
                                    <svg class="w-4 h-4 text-zinc-400 opacity-0 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                    </svg>
                                @endif
                            </span>
                        </button>
                    </th>
                    <th scope="col" class="sticky top-0 z-10 hidden border-b border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 bg-opacity-75 dark:bg-opacity-75 px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-100 backdrop-blur backdrop-filter sm:table-cell">
                        <button wire:click="sortBy('type')" class="flex items-center gap-1 group">
                            Tipo
                            <span class="inline-flex">
                                @if($sortField === 'type')
                                    @if($sortDirection === 'asc')
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    @endif
                                @else
                                    <svg class="w-4 h-4 text-zinc-400 opacity-0 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                    </svg>
                                @endif
                            </span>
                        </button>
                    </th>
                    <th scope="col" class="sticky top-0 z-10 hidden border-b border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 bg-opacity-75 dark:bg-opacity-75 px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-100 backdrop-blur backdrop-filter lg:table-cell">
                        <button wire:click="sortBy('size')" class="flex items-center gap-1 group">
                            Tamaño
                            <span class="inline-flex">
                                @if($sortField === 'size')
                                    @if($sortDirection === 'asc')
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    @endif
                                @else
                                    <svg class="w-4 h-4 text-zinc-400 opacity-0 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                    </svg>
                                @endif
                            </span>
                        </button>
                    </th>
                    <th scope="col" class="sticky top-0 z-10 border-b border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 bg-opacity-75 dark:bg-opacity-75 px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-100 backdrop-blur backdrop-filter">
                        <button wire:click="sortBy('last_modified')" class="flex items-center gap-1 group">
                            Última modificación
                            <span class="inline-flex">
                                @if($sortField === 'last_modified')
                                    @if($sortDirection === 'asc')
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    @endif
                                @else
                                    <svg class="w-4 h-4 text-zinc-400 opacity-0 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                    </svg>
                                @endif
                            </span>
                        </button>
                    </th>
                    <th scope="col" class="sticky top-0 z-10 border-b border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 bg-opacity-75 dark:bg-opacity-75 py-3.5 pl-3 pr-4 backdrop-blur backdrop-filter sm:pr-6 lg:pr-8">
                        <span class="sr-only">Acciones</span>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-zinc-800">
                @forelse($files as $file)
                    <tr 
                        wire:key="{{ $file['path'] }}" 
                        class="group hover:bg-zinc-50 dark:hover:bg-zinc-700"
                        :class="{'bg-blue-50 dark:bg-blue-900/20': selectedItems.includes('{{ $file['path'] }}')}"
                    >
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm">
                            <div class="flex items-center">
                                <input 
                                    type="checkbox" 
                                    class="h-4 w-4 rounded border-zinc-300 text-blue-600 focus:ring-blue-600 dark:border-zinc-700 dark:bg-zinc-900"
                                    value="{{ $file['path'] }}"
                                    x-model="selectedItems"
                                    x-ref="fileCheckboxes"
                                >
                            </div>
                        </td>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-zinc-900 dark:text-zinc-100 sm:pl-6 lg:pl-8">
                            <div class="flex items-center">
                                @if($file['type'] === 'directory')
                                    <svg class="w-5 h-5 mr-2 text-yellow-500 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                    </svg>
                                    <button wire:click="navigateToDirectory('{{ $file['path'] }}')" class="hover:text-blue-600 dark:hover:text-blue-400 hover:underline">
                                        {{ $file['name'] }}
                                    </button>
                                @else
                                    <svg class="w-5 h-5 mr-2 text-blue-500 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                                    </svg>
                                    <button 
                                        x-on:click="previewUrl = '{{ $file['url'] }}'; $flux.modal('preview-file').show()" 
                                        class="hover:text-blue-600 dark:hover:text-blue-400 hover:underline"
                                    >
                                        {{ $file['name'] }}
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400 sm:table-cell">
                            {{ $file['type'] === 'directory' ? 'Directorio' : ($file['mime_type'] ?? 'Archivo') }}
                        </td>
                        <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400 lg:table-cell">
                            @if($file['type'] === 'file')
                                {{ $file['size'] < 1024 ? $file['size'] . ' B' : 
                                   ($file['size'] < 1048576 ? round($file['size'] / 1024, 2) . ' KB' : 
                                   round($file['size'] / 1048576, 2) . ' MB') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400">
                            {{ date('d/m/Y H:i', $file['last_modified']) }}
                        </td>
                        <td class="whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 lg:pr-8">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                @if($file['type'] === 'file')
                                    <flux:button as="a" href="{{ $file['url'] }}" target="_blank" download color="primary" variant="ghost" size="xs">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                    </flux:button>
                                @endif
                                <flux:button 
                                    wire:click="selectItem('{{ $file['path'] }}', '{{ $file['type'] }}')" 
                                    x-on:click="$flux.modal('rename-item').show()" 
                                    variant="ghost"
                                    size="xs"
                                    title="Renombrar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </flux:button>
                                <flux:button 
                                    wire:click="selectItem('{{ $file['path'] }}', '{{ $file['type'] }}')" 
                                    x-on:click="$flux.modal('delete-item').show()" 
                                    variant="ghost"
                                    size="xs"
                                    class="text-red-500 dark:text-red-400 hover:text-red-600 dark:hover:text-red-300"
                                    title="Eliminar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m4-10l-1 1m-3-1l-1 1m-4-1l-1 1m-1 5h14"></path>
                                    </svg>
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-zinc-500 dark:text-zinc-400">
                            <p>No hay archivos en este directorio.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Botones para abrir modales -->
    <div x-data>
        <flux:modal.trigger name="preview-file"></flux:modal.trigger>
        <flux:modal.trigger name="create-directory"></flux:modal.trigger>
        <flux:modal.trigger name="rename-item"></flux:modal.trigger>
        <flux:modal.trigger name="delete-item"></flux:modal.trigger>
        <flux:modal.trigger name="move-selected"></flux:modal.trigger>
    </div>

    <!-- Modal de previsualización de archivos -->
    <flux:modal name="preview-file" class="max-w-4xl w-full max-h-[90vh]" @close="previewUrl = null">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Vista previa del archivo</h3>
        </div>
        <div class="flex flex-col items-center justify-center">
            <template x-if="previewUrl?.toLowerCase().endsWith('.jpg') || previewUrl?.toLowerCase().endsWith('.jpeg') || previewUrl?.toLowerCase().endsWith('.png') || previewUrl?.toLowerCase().endsWith('.gif') || previewUrl?.toLowerCase().endsWith('.webp')">
                <img :src="previewUrl" class="max-w-full max-h-[70vh] object-contain" alt="Preview">
            </template>
            <template x-if="previewUrl?.toLowerCase().endsWith('.pdf')">
                <iframe :src="previewUrl" class="w-full h-[70vh]" frameborder="0"></iframe>
            </template>
            <template x-if="previewUrl?.toLowerCase().endsWith('.mp4') || previewUrl?.toLowerCase().endsWith('.webm') || previewUrl?.toLowerCase().endsWith('.ogg')">
                <video controls class="max-w-full max-h-[70vh]">
                    <source :src="previewUrl" type="video/mp4">
                    Tu navegador no soporta la reproducción de video.
                </video>
            </template>
            <template x-if="previewUrl?.toLowerCase().endsWith('.mp3') || previewUrl?.toLowerCase().endsWith('.wav')">
                <audio controls>
                    <source :src="previewUrl">
                    Tu navegador no soporta la reproducción de audio.
                </audio>
            </template>
            <!-- Para otros tipos de archivo, mostrar un enlace de descarga -->
            <template x-if="!previewUrl?.toLowerCase().endsWith('.jpg') && !previewUrl?.toLowerCase().endsWith('.jpeg') && !previewUrl?.toLowerCase().endsWith('.png') && !previewUrl?.toLowerCase().endsWith('.gif') && !previewUrl?.toLowerCase().endsWith('.webp') && !previewUrl?.toLowerCase().endsWith('.pdf') && !previewUrl?.toLowerCase().endsWith('.mp4') && !previewUrl?.toLowerCase().endsWith('.webm') && !previewUrl?.toLowerCase().endsWith('.ogg') && !previewUrl?.toLowerCase().endsWith('.mp3') && !previewUrl?.toLowerCase().endsWith('.wav')">
                <div class="text-center">
                    <p class="mb-4 text-zinc-800 dark:text-zinc-200">No se puede previsualizar este tipo de archivo.</p>
                    <flux:button as="a" href="javascript:void(0)" @click.prevent="window.location.href=previewUrl" download color="primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Descargar archivo
                    </flux:button>
                </div>
            </template>
        </div>
    </flux:modal>

    <!-- Modal para crear directorio -->
    <flux:modal name="create-directory" class="max-w-md w-full">
        <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 mb-4">Crear nuevo directorio</h3>
        <form wire:submit="createDirectory">
            <div class="mb-4">
                <flux:input
                    id="newDirectoryName"
                    wire:model="newDirectoryName"
                    label="Nombre del directorio"
                    placeholder="Nombre del directorio"
                    required
                />
            </div>
            <div class="flex justify-end gap-3">
                <flux:modal.close>
                    <flux:button color="neutral">
                        Cancelar
                    </flux:button>
                </flux:modal.close>
                <flux:button type="submit" color="primary">
                    Crear
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Modal para renombrar -->
    <flux:modal name="rename-item" class="max-w-md w-full">
        <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 mb-4">Renombrar</h3>
        <form wire:submit="renameItem">
            <div class="mb-4">
                <flux:input
                    id="newName"
                    wire:model="newName"
                    label="Nuevo nombre"
                    placeholder="Nuevo nombre"
                    required
                />
            </div>
            <div class="flex justify-end gap-3">
                <flux:modal.close>
                    <flux:button color="neutral">
                        Cancelar
                    </flux:button>
                </flux:modal.close>
                <flux:button type="submit" color="primary">
                    Renombrar
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Modal de confirmación para eliminar -->
    <flux:modal name="delete-item" class="max-w-md w-full">
        <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 mb-2">Confirmar eliminación</h3>
        <p class="text-zinc-600 dark:text-zinc-400 mb-4">¿Estás seguro de que deseas eliminar este item? Esta acción no se puede deshacer.</p>
        <div class="flex justify-end gap-3">
            <flux:modal.close>
                <flux:button color="neutral">
                    Cancelar
                </flux:button>
            </flux:modal.close>
            <flux:button wire:click="deleteItem" @click="$flux.modal('delete-item').close()" color="danger">
                Eliminar
            </flux:button>
        </div>
    </flux:modal>

    <!-- Modal de confirmación para eliminar selección -->
    <flux:modal name="delete-selected" class="max-w-md w-full">
        <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 mb-2">Confirmar eliminación múltiple</h3>
        <p class="text-zinc-600 dark:text-zinc-400 mb-4">
            ¿Estás seguro de que deseas eliminar <span x-text="selectedItems.length"></span> elementos seleccionados? 
            Esta acción no se puede deshacer.
        </p>
        <div class="flex justify-end gap-3">
            <flux:modal.close>
                <flux:button color="neutral">
                    Cancelar
                </flux:button>
            </flux:modal.close>
            <flux:button wire:click="deleteMultiple()" @click="$wire.deleteSelected(selectedItems).then(() => { selectedItems = []; $flux.modal('delete-selected').close(); })" color="danger">
                Eliminar
            </flux:button>
        </div>
    </flux:modal>

    <!-- Modal para mover elementos -->
    <flux:modal name="move-selected" class="max-w-xl w-full">
        <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 mb-4">Mover elementos</h3>
        <form wire:submit="moveItems">
            <div class="mb-4">
                <p class="text-zinc-600 dark:text-zinc-400 mb-4">
                    Selecciona la carpeta de destino para mover <span x-text="selectedItems.length"></span> elemento(s).
                </p>
                
                <input type="hidden" wire:model="moveDestination" value="">
                
                <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg max-h-60 overflow-y-auto">
                    <!-- Opción de carpeta raíz -->
                    <div 
                        class="p-3 flex items-center cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors"
                        :class="{'bg-blue-50 dark:bg-blue-900/20': $wire.moveDestination === ''}"
                        @click="$wire.set('moveDestination', '')"
                    >
                        <svg class="w-5 h-5 mr-3 text-yellow-500 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                        </svg>
                        <span class="font-medium text-zinc-900 dark:text-zinc-100">/ (Raíz)</span>
                    </div>
                    
                    <!-- Lista de carpetas disponibles -->
                    <div class="border-t border-zinc-200 dark:border-zinc-700">
                        @foreach($this->getMoveDestinations() as $dir => $name)
                            @if($dir !== '')
                                <div 
                                    class="p-3 flex items-center cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors"
                                    :class="{'bg-blue-50 dark:bg-blue-900/20': $wire.moveDestination === '{{ $dir }}'}"
                                    @click="$wire.set('moveDestination', '{{ $dir }}')"
                                >
                                    <svg class="w-5 h-5 mr-3 text-yellow-500 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                    </svg>
                                    <span class="text-zinc-700 dark:text-zinc-300">{{ $name }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                
                <!-- Destino seleccionado -->
                <div class="mt-3 p-3 border border-zinc-200 dark:border-zinc-700 rounded-lg bg-zinc-50 dark:bg-zinc-800">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Destino seleccionado:</p>
                    <div class="flex items-center mt-1">
                        <svg class="w-5 h-5 mr-2 text-yellow-500 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                        </svg>
                        <span class="font-medium text-zinc-900 dark:text-zinc-100" x-text="$wire.moveDestination === '' ? '/ (Raíz)' : $wire.moveDestination"></span>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <flux:modal.close>
                    <flux:button color="neutral">
                        Cancelar
                    </flux:button>
                </flux:modal.close>
                <flux:button type="submit" color="primary">
                    Mover
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</div> 