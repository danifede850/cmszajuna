<div 
    class="w-full h-full bg-white dark:bg-zinc-800 rounded-lg shadow-sm"
    x-data="{
        showUploadModal: false,
        showCreateDirModal: false,
        showPreviewModal: false,
        showVideoModal: false,
        showStorageHelp: false,
        previewFile: null,
        videoFile: null,
        confirmDelete: false,
        isDragging: false,
        
        openPreview(file) {
            // Si es un video, abrir el modal de video específico
            if (this.isVideo(file.extension)) {
                this.openVideoModal(file);
            } else {
                this.previewFile = file;
                this.showPreviewModal = true;
            }
        },
        
        openVideoModal(file) {
            this.videoFile = file;
            this.showVideoModal = true;
            // Prevenir scroll del body cuando el modal está abierto
            document.body.style.overflow = 'hidden';
        },
        
        closeVideoModal() {
            this.showVideoModal = false;
            this.videoFile = null;
            // Restaurar scroll del body
            document.body.style.overflow = '';
        },
        
        isImage(extension) {
            return ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension.toLowerCase());
        },
        
        isVideo(extension) {
            return ['mp4', 'webm', 'ogg', 'mov', 'avi', 'wmv', 'flv', 'm4v', 'mkv'].includes(extension.toLowerCase());
        },
        
        isAudio(extension) {
            return ['mp3', 'wav'].includes(extension.toLowerCase());
        },
        
        isPdf(extension) {
            return extension.toLowerCase() === 'pdf';
        },
        
        isText(extension) {
            return ['txt', 'html', 'css', 'js', 'json'].includes(extension.toLowerCase());
        },
        
        isArchive(extension) {
            return ['zip', 'rar', 'tar', 'gz'].includes(extension.toLowerCase());
        },
        
        getIconClass(extension) {
            if (this.isImage(extension)) return 'fa-file-image';
            if (this.isVideo(extension)) return 'fa-file-video';
            if (this.isAudio(extension)) return 'fa-file-audio';
            if (this.isPdf(extension)) return 'fa-file-pdf';
            if (this.isText(extension)) return 'fa-file-code';
            if (this.isArchive(extension)) return 'fa-file-archive';
            
            return 'fa-file';
        },
        
        handleFileDrop(event) {
            this.isDragging = false;
            if (event.dataTransfer.files.length) {
                if (event.dataTransfer.files.length === 1) {
                    // Archivo único
                    this.$refs.fileInput.files = event.dataTransfer.files;
                    this.$wire.uploadFile();
                } else {
                    // Múltiples archivos - cambiar al modo múltiple automáticamente
                    this.uploadMode = 'multiple';
                    this.$wire.set('multipleFiles', Array.from(event.dataTransfer.files));
                }
            }
        },
        
        // Métodos para limpiar referencias a archivos obsoletos
        closePreviewAndReset() {
            this.showPreviewModal = false;
            this.previewFile = null;
        },
        
        // Métodos para el modal de video
        closeVideoAndReset() {
            this.closeVideoModal();
        }
    }"
    @dragover.prevent="isDragging = true"
    @dragleave.prevent="isDragging = false"
    @drop.prevent="handleFileDrop($event)"
    @file-uploaded.window="$wire.refreshFiles()"
    @files-uploaded.window="$wire.refreshFiles()"
    @files-deleted.window="closePreviewAndReset(); $wire.refreshFiles()"
    @file-extracted.window="$wire.refreshFiles()"
    @files-moved.window="closePreviewAndReset(); $wire.refreshFiles()"
    @close-upload-modal.window="showUploadModal = false"
    @disk-changed.window="
        const detail = $event.detail;
        if (detail.type === 'warning') {
            $dispatch('toast', {message: detail.message, type: 'warning'});
        } else {
            $dispatch('toast', {message: detail.message, type: 'success'});
        }
    "
>
    <div class="flex flex-col h-full">
        <!-- Barra superior con controles -->
        <div class="p-2 border-b border-gray-200 dark:border-zinc-700 flex justify-between items-center">
            <div class="flex items-center">
                <h1 class="text-base font-semibold text-gray-800 dark:text-zinc-100">
                    @if($fileManagerMode === 'selector')
                        Seleccionar Imagen
                    @else
                        Gestor de Archivos
                    @endif
                </h1>
                
                <!-- Selector de disco mejorado -->
                <div class="ml-4 flex items-center space-x-3">
                    <div class="flex items-center space-x-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-zinc-300">
                            Almacenamiento:
                        </label>
                        <select 
                            wire:model.live="disk" 
                            class="text-sm rounded border-gray-300 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                        >
                            <option value="public">📁 Público (Acceso web)</option>
                            <option value="local">🔒 Local (Privado)</option>
                        </select>
                    </div>
                    
                    <!-- Indicador visual del tipo de disco -->
                    <div class="flex items-center space-x-2">
                        @if($disk === 'public')
                            <div class="flex items-center px-2 py-1 bg-green-100 dark:bg-green-900/30 rounded text-xs">
                                <i class="fas fa-globe text-green-600 dark:text-green-400 mr-1"></i>
                                <span class="text-green-700 dark:text-green-300 font-medium">Público</span>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-zinc-400">
                                Los archivos tienen URL pública
                            </div>
                        @else
                            <div class="flex items-center px-2 py-1 bg-orange-100 dark:bg-orange-900/30 rounded text-xs">
                                <i class="fas fa-lock text-orange-600 dark:text-orange-400 mr-1"></i>
                                <span class="text-orange-700 dark:text-orange-300 font-medium">Privado</span>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-zinc-400">
                                Solo acceso interno del servidor
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="flex space-x-1">
                @if($fileManagerMode === 'selector')
                    <!-- Botones adicionales para el modo selector -->
                    <button 
                        type="button"
                        @click="$dispatch('close-modal', {name: 'file-manager-modal'})"
                        class="px-2 py-1 text-sm bg-gray-200 dark:bg-zinc-700 dark:text-zinc-100 rounded hover:bg-gray-300 dark:hover:bg-zinc-600 transition-colors"
                    >
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                @else
                    <!-- Botón para alternar vista -->
                    <button 
                        type="button"
                        wire:click="toggleViewMode"
                        class="px-2 py-1 text-sm bg-gray-200 dark:bg-zinc-700 dark:text-zinc-100 rounded hover:bg-gray-300 dark:hover:bg-zinc-600 transition-colors"
                    >
                        <i class="fas {{ $viewMode === 'grid' ? 'fa-list' : 'fa-th' }}"></i>
                    </button>
                    
                    <!-- Botón de subida de archivos -->
                    <button 
                        type="button"
                        @click="showUploadModal = true"
                        class="px-2 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors"
                    >
                        <i class="fas fa-upload mr-1"></i> Subir
                    </button>
                    
                    <!-- Botón de crear directorio -->
                    <button 
                        type="button"
                        @click="showCreateDirModal = true"
                        class="px-2 py-1 text-sm bg-green-600 text-white rounded hover:bg-green-700 transition-colors"
                    >
                        <i class="fas fa-folder-plus mr-1"></i> Nuevo
                    </button>
                    
                    <!-- Botón de mover (solo visible si hay seleccionados) -->
                    <button 
                        type="button"
                        x-show="$wire.selectedFiles.length > 0"
                        x-cloak
                        wire:click="startMovingFiles"
                        class="px-2 py-1 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700 transition-colors"
                    >
                        <i class="fas fa-exchange-alt mr-1"></i> Mover
                    </button>
                    
                    <!-- Botón de comprimir (solo visible si hay seleccionados) -->
                    <button 
                        type="button"
                        x-show="$wire.selectedFiles.length > 0"
                        x-cloak
                        wire:click="compressFiles"
                        class="px-2 py-1 text-sm bg-yellow-600 text-white rounded hover:bg-yellow-700 transition-colors"
                    >
                        <i class="fas fa-file-archive mr-1"></i> Comprimir
                    </button>
                    
                    <!-- Botón de eliminar (solo visible si hay seleccionados) -->
                    <button 
                        type="button"
                        x-show="$wire.selectedFiles.length > 0"
                        x-cloak
                        @click="confirmDelete = true"
                        class="px-2 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition-colors"
                    >
                        <i class="fas fa-trash mr-1"></i> Eliminar
                    </button>
                    
                    <!-- Botón de ayuda -->
                    <button 
                        type="button"
                        @click="showStorageHelp = !showStorageHelp"
                        class="px-2 py-1 text-sm bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors"
                        title="Información sobre tipos de almacenamiento"
                    >
                        <i class="fas fa-question-circle"></i>
                    </button>
                @endif
            </div>
        </div>
        
        <!-- Aviso informativo para disco local -->
        @if($disk === 'local')
            <div class="mx-2 mt-2 p-3 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-lg">
                <div class="flex items-start space-x-2">
                    <i class="fas fa-info-circle text-orange-500 dark:text-orange-400 mt-0.5"></i>
                    <div>
                        <h4 class="text-sm font-medium text-orange-800 dark:text-orange-200">
                            Almacenamiento Local (Privado)
                        </h4>
                        <p class="text-xs text-orange-700 dark:text-orange-300 mt-1">
                            Los archivos en almacenamiento local no tienen URL pública. Las funciones de previsualización, reproducción de videos y descarga directa no estarán disponibles desde el navegador web.
                        </p>
                        <div class="flex items-center space-x-4 mt-2 text-xs">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-check text-green-600 dark:text-green-400"></i>
                                <span class="text-orange-700 dark:text-orange-300">Máxima seguridad</span>
                            </div>
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-times text-red-600 dark:text-red-400"></i>
                                <span class="text-orange-700 dark:text-orange-300">Sin acceso web directo</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                 @endif
         
         <!-- Panel de ayuda sobre almacenamiento -->
         <div x-show="showStorageHelp" x-cloak class="mx-2 mt-2 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
             <div class="flex items-start justify-between">
                 <div class="flex-1">
                     <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-3">
                         <i class="fas fa-info-circle mr-2"></i>Tipos de Almacenamiento
                     </h4>
                     
                     <div class="grid md:grid-cols-2 gap-4 text-xs">
                         <!-- Almacenamiento Público -->
                         <div class="bg-white dark:bg-blue-950/30 rounded p-3 border border-green-200 dark:border-green-800">
                             <div class="flex items-center mb-2">
                                 <i class="fas fa-globe text-green-600 dark:text-green-400 mr-2"></i>
                                 <span class="font-medium text-green-800 dark:text-green-200">Almacenamiento Público</span>
                             </div>
                             <ul class="space-y-1 text-green-700 dark:text-green-300">
                                 <li><i class="fas fa-check text-green-600 dark:text-green-400 mr-1"></i> Archivos accesibles vía URL web</li>
                                 <li><i class="fas fa-check text-green-600 dark:text-green-400 mr-1"></i> Previsualización de imágenes</li>
                                 <li><i class="fas fa-check text-green-600 dark:text-green-400 mr-1"></i> Reproducción de videos</li>
                                 <li><i class="fas fa-check text-green-600 dark:text-green-400 mr-1"></i> Descarga directa desde navegador</li>
                                 <li><i class="fas fa-check text-green-600 dark:text-green-400 mr-1"></i> Ideal para contenido web</li>
                             </ul>
                             <div class="mt-2 p-2 bg-green-50 dark:bg-green-900/20 rounded">
                                 <span class="font-medium text-green-800 dark:text-green-200">Ruta:</span>
                                 <code class="text-green-700 dark:text-green-300 text-xs">storage/app/public/</code>
                             </div>
                         </div>
                         
                         <!-- Almacenamiento Local -->
                         <div class="bg-white dark:bg-blue-950/30 rounded p-3 border border-orange-200 dark:border-orange-800">
                             <div class="flex items-center mb-2">
                                 <i class="fas fa-lock text-orange-600 dark:text-orange-400 mr-2"></i>
                                 <span class="font-medium text-orange-800 dark:text-orange-200">Almacenamiento Local</span>
                             </div>
                             <ul class="space-y-1 text-orange-700 dark:text-orange-300">
                                 <li><i class="fas fa-shield-alt text-orange-600 dark:text-orange-400 mr-1"></i> Máxima seguridad y privacidad</li>
                                 <li><i class="fas fa-server text-orange-600 dark:text-orange-400 mr-1"></i> Solo acceso desde servidor</li>
                                 <li><i class="fas fa-times text-red-500 mr-1"></i> Sin previsualización web</li>
                                 <li><i class="fas fa-times text-red-500 mr-1"></i> Sin reproducción directa</li>
                                 <li><i class="fas fa-check text-orange-600 dark:text-orange-400 mr-1"></i> Ideal para documentos confidenciales</li>
                             </ul>
                             <div class="mt-2 p-2 bg-orange-50 dark:bg-orange-900/20 rounded">
                                 <span class="font-medium text-orange-800 dark:text-orange-200">Ruta:</span>
                                 <code class="text-orange-700 dark:text-orange-300 text-xs">storage/app/private/</code>
                             </div>
                         </div>
                     </div>
                     
                     <div class="mt-3 p-2 bg-blue-100 dark:bg-blue-900/30 rounded">
                         <span class="font-medium text-blue-800 dark:text-blue-200">💡 Consejo:</span>
                         <span class="text-blue-700 dark:text-blue-300 text-xs">
                             Usa almacenamiento público para imágenes y videos que necesitas mostrar en tu sitio web. 
                             Usa almacenamiento local para documentos confidenciales o archivos que requieren control de acceso.
                         </span>
                     </div>
                     
                     <div class="mt-2 p-2 bg-green-100 dark:bg-green-900/30 rounded">
                         <span class="font-medium text-green-800 dark:text-green-200">🎓 Aprende más:</span>
                         <a href="{{ route('test.local.storage') }}" 
                            target="_blank"
                            class="text-green-700 dark:text-green-300 text-xs hover:underline ml-1">
                             Ver demostración completa del almacenamiento local →
                         </a>
                     </div>
                 </div>
                 
                 <button 
                     type="button"
                     @click="showStorageHelp = false"
                     class="ml-2 text-blue-500 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-200"
                 >
                     <i class="fas fa-times"></i>
                 </button>
             </div>
         </div>
         
         <!-- Barra de navegación y búsqueda -->
        <div class="p-2 border-b border-gray-200 dark:border-zinc-700 flex justify-between items-center">
            <div class="flex items-center space-x-1">
                <!-- Botón de regresar (solo visible si no estamos en el directorio raíz) -->
                @if($currentPath)
                    <button 
                        type="button"
                        wire:click="goToParentDirectory"
                        class="px-2 py-1 text-sm bg-gray-200 dark:bg-zinc-700 dark:text-zinc-100 rounded hover:bg-gray-300 dark:hover:bg-zinc-600 transition-colors"
                        title="Volver al directorio anterior"
                    >
                        <i class="fas fa-arrow-left"></i>
                    </button>
                @endif
                
                <!-- Ruta actual -->
                <div class="text-xs text-gray-600 dark:text-zinc-300">
                    <span wire:click="navigateTo('')" class="cursor-pointer hover:underline">Root</span>
                    @if($currentPath)
                        @foreach(explode('/', $currentPath) as $index => $folder)
                            <span class="mx-1">/</span>
                            <span 
                                wire:click="navigateTo('{{ implode('/', array_slice(explode('/', $currentPath), 0, $index + 1)) }}')"
                                class="cursor-pointer hover:underline"
                            >
                                {{ $folder }}
                            </span>
                        @endforeach
                    @endif
                </div>
            </div>
            
            <!-- Búsqueda -->
            <div class="w-1/3">
                <div class="relative">
                    <input 
                        type="text" 
                        wire:model.live.debounce.500ms="searchTerm" 
                        placeholder="Buscar..."
                        class="w-full text-sm rounded border-gray-300 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 pl-8 py-1"
                    >
                    <div class="absolute inset-y-0 left-0 flex items-center pl-2">
                        <i class="fas fa-search text-gray-400 dark:text-zinc-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Contenido principal -->
        <div class="flex-grow overflow-auto p-2 dark:bg-zinc-800">
            <!-- Zona de drop para archivos -->
            <div 
                x-show="isDragging"
                x-cloak
                class="absolute inset-0 bg-blue-500 bg-opacity-20 flex items-center justify-center border-2 border-blue-500 border-dashed z-10 rounded-lg"
            >
                <div class="text-center text-blue-500 dark:text-blue-400">
                    <i class="fas fa-cloud-upload-alt text-3xl mb-1"></i>
                    <p class="text-base">Suelta aquí para subir</p>
                </div>
            </div>
            
            <!-- Mensaje si no hay archivos -->
            @if(empty($directories) && empty($files))
                <div class="flex flex-col items-center justify-center h-full text-gray-500 dark:text-zinc-400">
                    <i class="fas fa-folder-open text-3xl mb-1"></i>
                    <p class="text-sm">No hay archivos ni directorios</p>
                </div>
            @else
                <!-- Vista en cuadrícula -->
                @if($viewMode === 'grid')
                    <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-8 gap-2">
                        <!-- Directorios -->
                        @foreach($directories as $directory)
                            <div 
                                class="border border-gray-200 dark:border-zinc-700 rounded p-2 flex flex-col items-center hover:bg-gray-50 dark:hover:bg-zinc-700 cursor-pointer transition-colors dark:text-zinc-100"
                                :class="{'border-blue-500 bg-blue-50 dark:bg-blue-900/20': $wire.selectedFiles.includes('{{ $directory['path'] }}/')}"
                            >
                                <div class="relative">
                                    <i class="fas fa-folder text-xl text-yellow-400"></i>
                                    <div 
                                        class="absolute -top-1 -right-1 w-4 h-4 bg-white dark:bg-zinc-800 border dark:border-zinc-600 rounded-full flex items-center justify-center cursor-pointer"
                                        wire:click.stop="toggleSelect('{{ $directory['path'] }}', true)"
                                    >
                                        <i 
                                            class="fas text-xs" 
                                            :class="$wire.selectedFiles.includes('{{ $directory['path'] }}/') ? 'fa-check text-blue-500' : 'fa-plus text-gray-400 dark:text-zinc-400'"
                                        ></i>
                                    </div>
                                </div>
                                <div 
                                    class="mt-1 text-center w-full truncate text-xs"
                                    wire:click="navigateTo('{{ $directory['path'] }}')"
                                >
                                    {{ $directory['name'] }}
                                </div>
                            </div>
                        @endforeach
                        
                        <!-- Archivos -->
                        @foreach($files as $file)
                            <div 
                                class="border border-gray-200 dark:border-zinc-700 rounded p-2 flex flex-col items-center hover:bg-gray-50 dark:hover:bg-zinc-700 cursor-pointer transition-colors relative dark:text-zinc-100"
                                :class="{'border-blue-500 bg-blue-50 dark:bg-blue-900/20': $wire.selectedFiles.includes('{{ $file['path'] }}')}"
                            >
                                <div class="relative">
                                    <!-- Mostrar miniatura para imágenes -->
                                    @if(in_array(strtolower($file['extension']), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                        @if($file['url'] && $disk === 'public')
                                            <img 
                                                src="{{ $file['url'] }}" 
                                                alt="{{ $file['name'] }}" 
                                                class="w-10 h-10 object-cover rounded"
                                                loading="lazy"
                                                style="will-change: transform;"
                                                @if($fileManagerMode === 'selector')
                                                    @click="$wire.selectFileForEditor('{{ $file['path'] }}')"
                                                @else
                                                    @click="openPreview($wire.files[{{ $loop->index }}])"
                                                @endif
                                            >
                                        @else
                                            <!-- Icono de imagen cuando no hay URL pública -->
                                            <div class="w-10 h-10 bg-gray-100 dark:bg-zinc-700 rounded flex items-center justify-center border-2 border-dashed border-gray-300 dark:border-zinc-600"
                                                @if($fileManagerMode === 'selector')
                                                    @click="$wire.selectFileForEditor('{{ $file['path'] }}')"
                                                @else
                                                    @click="openPreview($wire.files[{{ $loop->index }}])"
                                                @endif
                                            >
                                                <i class="fas fa-image text-gray-400 dark:text-zinc-400"></i>
                                            </div>
                                        @endif
                                        
                                        <!-- Botón de selección en modo selector -->
                                        @if($fileManagerMode === 'selector')
                                            <div 
                                                class="absolute -top-1 -right-1 w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-600"
                                                wire:click="selectFileForEditor('{{ $file['path'] }}')"
                                            >
                                                <i class="fas fa-check text-xs"></i>
                                            </div>
                                        @endif
                                    @else
                                        <!-- Icono para otros tipos de archivo -->
                                        <i 
                                            class="fas text-xl text-gray-400 dark:text-zinc-300" 
                                            :class="getIconClass('{{ $file['extension'] }}')"
                                            @if($fileManagerMode === 'selector' && in_array(strtolower($file['extension']), ['svg']))
                                                @click="$wire.selectFileForEditor('{{ $file['path'] }}')"
                                            @else
                                                @click="openPreview($wire.files[{{ $loop->index }}])"
                                            @endif
                                        ></i>
                                        
                                        <!-- Botón de selección para SVG en modo selector -->
                                        @if($fileManagerMode === 'selector' && in_array(strtolower($file['extension']), ['svg']))
                                            <div 
                                                class="absolute -top-1 -right-1 w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-600"
                                                wire:click="selectFileForEditor('{{ $file['path'] }}')"
                                            >
                                                <i class="fas fa-check text-xs"></i>
                                            </div>
                                        @endif
                                    @endif
                                    
                                    @if($fileManagerMode !== 'selector')
                                        <div 
                                            class="absolute -top-1 -right-1 w-4 h-4 bg-white dark:bg-zinc-800 border dark:border-zinc-600 rounded-full flex items-center justify-center cursor-pointer"
                                            wire:click.stop="toggleSelect('{{ $file['path'] }}')"
                                        >
                                            <i 
                                                class="fas text-xs" 
                                                :class="$wire.selectedFiles.includes('{{ $file['path'] }}') ? 'fa-check text-blue-500' : 'fa-plus text-gray-400 dark:text-zinc-400'"
                                            ></i>
                                        </div>
                                    @endif
                                </div>
                                <div 
                                    class="mt-1 text-center w-full truncate text-xs"
                                    @if($fileManagerMode !== 'selector')
                                        @click="openPreview($wire.files[{{ $loop->index }}])"
                                    @endif
                                >
                                    {{ $file['name'] }}
                                </div>
                                <div class="text-[10px] text-gray-500 dark:text-zinc-400">{{ $file['size'] }}</div>
                                @if($disk === 'local')
                                    <!-- Botones para archivos locales -->
                                    <div class="mt-1 flex space-x-1">
                                        <a 
                                            href="{{ route('local-file.download', ['filename' => urlencode($file['path'])]) }}"
                                            target="_blank"
                                            class="px-1 py-0.5 text-[8px] bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors"
                                            title="Descargar archivo"
                                        >
                                            <i class="fas fa-download"></i>
                                        </a>
                                        @if(in_array(strtolower($file['extension']), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf']))
                                            <a 
                                                href="{{ route('local-file.serve', ['filename' => urlencode($file['path'])]) }}"
                                                target="_blank"
                                                class="px-1 py-0.5 text-[8px] bg-green-500 text-white rounded hover:bg-green-600 transition-colors"
                                                title="Ver archivo"
                                            >
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Vista en lista -->
                    <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-zinc-700">
                        <thead class="bg-gray-50 dark:bg-zinc-700">
                            <tr>
                                <th class="w-8 px-2 py-1">
                                    <!-- Seleccionar todos -->
                                    <input 
                                        type="checkbox" 
                                        class="rounded border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                        @click="$wire.selectedFiles.length === {{ count($directories) + count($files) }} ? $wire.clearSelection() : $wire.selectAll()"
                                        :checked="$wire.selectedFiles.length === {{ count($directories) + count($files) }} && {{ count($directories) + count($files) }} > 0"
                                    >
                                </th>
                                <th 
                                    class="px-2 py-1 text-left text-xs font-medium text-gray-500 dark:text-zinc-300 uppercase tracking-wider cursor-pointer"
                                    wire:click="setSort('name')"
                                >
                                    Nombre
                                    @if($sortBy === 'name')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                    @endif
                                </th>
                                <th 
                                    class="px-2 py-1 text-left text-xs font-medium text-gray-500 dark:text-zinc-300 uppercase tracking-wider cursor-pointer"
                                    wire:click="setSort('size')"
                                >
                                    Tamaño
                                    @if($sortBy === 'size')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                    @endif
                                </th>
                                <th 
                                    class="px-2 py-1 text-left text-xs font-medium text-gray-500 dark:text-zinc-300 uppercase tracking-wider cursor-pointer"
                                    wire:click="setSort('date')"
                                >
                                    Modificado
                                    @if($sortBy === 'date')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                    @endif
                                </th>
                                <th class="px-2 py-1 text-left text-xs font-medium text-gray-500 dark:text-zinc-300 uppercase tracking-wider">
                                    Acceso
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-zinc-800 divide-y divide-gray-200 dark:divide-zinc-700">
                            <!-- Directorios -->
                            @foreach($directories as $directory)
                                <tr class="hover:bg-gray-50 dark:hover:bg-zinc-700 dark:text-zinc-100 text-xs" :class="{'bg-blue-50 dark:bg-blue-900/20': $wire.selectedFiles.includes('{{ $directory['path'] }}/')}">
                                    <td class="px-2 py-1">
                                        <input 
                                            type="checkbox" 
                                            class="rounded border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                            wire:model.live="selectedFiles"
                                            value="{{ $directory['path'] }}/"
                                        >
                                    </td>
                                    <td class="px-2 py-1">
                                        <div class="flex items-center">
                                            <i class="fas fa-folder text-yellow-400 mr-1"></i>
                                            <span 
                                                class="font-medium text-blue-600 dark:text-blue-400 hover:underline cursor-pointer"
                                                wire:click="navigateTo('{{ $directory['path'] }}')"
                                            >
                                                {{ $directory['name'] }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-2 py-1"><span class="text-gray-400 dark:text-zinc-500">—</span></td>
                                    <td class="px-2 py-1"><span class="text-gray-400 dark:text-zinc-500">—</span></td>
                                    <td class="px-2 py-1"><span class="text-gray-400 dark:text-zinc-500">—</span></td>
                                </tr>
                            @endforeach
                            
                            <!-- Archivos -->
                            @foreach($files as $file)
                                <tr class="hover:bg-gray-50 dark:hover:bg-zinc-700 dark:text-zinc-100 text-xs" :class="{'bg-blue-50 dark:bg-blue-900/20': $wire.selectedFiles.includes('{{ $file['path'] }}')}">
                                    <td class="px-2 py-1">
                                        <input 
                                            type="checkbox" 
                                            class="rounded border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                            wire:model.live="selectedFiles"
                                            value="{{ $file['path'] }}"
                                        >
                                    </td>
                                    <td class="px-2 py-1">
                                        <div class="flex items-center">
                                            <i 
                                                class="fas mr-1" 
                                                :class="getIconClass('{{ $file['extension'] }}')"
                                            ></i>
                                            <span 
                                                class="font-medium hover:underline cursor-pointer"
                                                @click="openPreview($wire.files[{{ $loop->index }}])"
                                            >
                                                {{ $file['name'] }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-2 py-1">{{ $file['size'] }}</td>
                                    <td class="px-2 py-1">{{ date('d/m/Y H:i', $file['last_modified']) }}</td>
                                    <td class="px-2 py-1">
                                        @if($disk === 'public')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200">
                                                <i class="fas fa-globe mr-1"></i> Público
                                            </span>
                                        @else
                                            <div class="flex items-center space-x-2">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-orange-100 dark:bg-orange-900/30 text-orange-800 dark:text-orange-200">
                                                    <i class="fas fa-lock mr-1"></i> Privado
                                                </span>
                                                <!-- Acciones para archivos locales -->
                                                <div class="flex space-x-1">
                                                    <a 
                                                        href="{{ route('local-file.download', ['filename' => urlencode($file['path'])]) }}"
                                                        target="_blank"
                                                        class="px-1 py-0.5 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors"
                                                        title="Descargar"
                                                    >
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                    @if(in_array(strtolower($file['extension']), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf']))
                                                        <a 
                                                            href="{{ route('local-file.serve', ['filename' => urlencode($file['path'])]) }}"
                                                            target="_blank"
                                                            class="px-1 py-0.5 text-xs bg-green-500 text-white rounded hover:bg-green-600 transition-colors"
                                                            title="Ver"
                                                        >
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            @endif
        </div>
    </div>
    
    <!-- Modal de subida de archivos -->
    <div 
        x-show="showUploadModal" 
        x-cloak
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        x-data="{ uploadMode: 'single' }"
    >
        <div 
            class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg max-w-lg w-full p-4 dark:text-zinc-100"
            @click.outside="showUploadModal = false"
        >
            <h2 class="text-lg font-semibold mb-4">Subir archivos</h2>
            
            <!-- Selector de modo de subida -->
            <div class="mb-4">
                <div class="flex space-x-2 p-1 bg-gray-100 dark:bg-zinc-700 rounded-lg">
                    <button 
                        type="button"
                        @click="uploadMode = 'single'"
                        :class="uploadMode === 'single' ? 'bg-white dark:bg-zinc-600 shadow-sm' : 'hover:bg-gray-200 dark:hover:bg-zinc-600'"
                        class="flex-1 px-3 py-2 text-sm font-medium rounded-md transition-colors"
                    >
                        <i class="fas fa-file mr-1"></i> Archivo único
                    </button>
                    <button 
                        type="button"
                        @click="uploadMode = 'multiple'"
                        :class="uploadMode === 'multiple' ? 'bg-white dark:bg-zinc-600 shadow-sm' : 'hover:bg-gray-200 dark:hover:bg-zinc-600'"
                        class="flex-1 px-3 py-2 text-sm font-medium rounded-md transition-colors"
                    >
                        <i class="fas fa-files mr-1"></i> Múltiples archivos
                    </button>
                </div>
            </div>
            
            <!-- Formulario de archivo único -->
            <div x-show="uploadMode === 'single'">
                <form wire:submit="uploadFile">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Seleccionar archivo <span class="text-red-500">*</span></label>
                        <input 
                            type="file" 
                            wire:model="fileUpload"
                            x-ref="fileInput"
                            class="w-full text-sm px-3 py-2 border rounded-lg dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                            accept="image/*,.webp,video/*,audio/*,.pdf,.zip,.rar,.doc,.docx,.xls,.xlsx,.txt"
                        >
                        <div class="mt-2 text-xs text-gray-500 dark:text-zinc-400">
                            Formatos soportados: Imágenes (JPG, PNG, GIF, WebP, SVG), videos (MP4, WebM, OGG, MOV, AVI, WMV), documentos, archivos comprimidos (máx. 50MB)
                        </div>
                        @error('fileUpload') 
                            <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> 
                        @enderror
                    </div>
                    
                    <div class="flex justify-end space-x-2">
                        <button 
                            type="button"
                            @click="showUploadModal = false"
                            class="px-4 py-2 text-sm bg-gray-200 dark:bg-zinc-700 dark:text-zinc-100 rounded-lg hover:bg-gray-300 dark:hover:bg-zinc-600 transition-colors"
                        >
                            Cancelar
                        </button>
                        <button 
                            type="submit"
                            class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-75"
                        >
                            <span wire:loading.remove wire:target="uploadFile">
                                <i class="fas fa-upload mr-1"></i> Subir archivo
                            </span>
                            <span wire:loading wire:target="uploadFile">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Subiendo...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Formulario de múltiples archivos -->
            <div x-show="uploadMode === 'multiple'">
                <form wire:submit="uploadMultipleFiles">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Seleccionar múltiples archivos <span class="text-red-500">*</span></label>
                        <input 
                            type="file" 
                            wire:model="multipleFiles"
                            multiple
                            class="w-full text-sm px-3 py-2 border rounded-lg dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                            accept="image/*,.webp,video/*,audio/*,.pdf,.zip,.rar,.doc,.docx,.xls,.xlsx,.txt"
                        >
                        <div class="mt-2 text-xs text-gray-500 dark:text-zinc-400">
                            Puedes seleccionar múltiples archivos a la vez. Mantén presionado Ctrl (Cmd en Mac) para seleccionar varios archivos. Se recomienda WebP para mejor compresión.
                        </div>
                        @error('multipleFiles') 
                            <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> 
                        @enderror
                        @error('multipleFiles.*') 
                            <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> 
                        @enderror
                    </div>
                    
                    <!-- Vista previa de archivos seleccionados -->
                    @if(count($multipleFiles) > 0)
                        <div class="mb-4">
                            <h4 class="text-sm font-medium mb-2">Archivos seleccionados ({{ count($multipleFiles) }}):</h4>
                            <div class="max-h-32 overflow-y-auto bg-gray-50 dark:bg-zinc-700 rounded-lg p-2">
                                @foreach($multipleFiles as $index => $file)
                                    <div class="flex items-center justify-between py-1 px-2 text-xs">
                                        <span class="text-gray-700 dark:text-zinc-300">{{ $file->getClientOriginalName() }}</span>
                                        <span class="text-gray-500 dark:text-zinc-400">{{ number_format($file->getSize() / 1024, 1) }} KB</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Progreso de subida -->
                    @if($uploadingMultiple)
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium">Subiendo archivos...</span>
                                <span class="text-sm text-gray-500">{{ count($uploadProgress) }}/{{ count($multipleFiles) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-zinc-700 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                                     style="width: {{ count($multipleFiles) > 0 ? (count($uploadProgress) / count($multipleFiles)) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="flex justify-end space-x-2">
                        <button 
                            type="button"
                            @click="showUploadModal = false"
                            class="px-4 py-2 text-sm bg-gray-200 dark:bg-zinc-700 dark:text-zinc-100 rounded-lg hover:bg-gray-300 dark:hover:bg-zinc-600 transition-colors"
                            wire:loading.attr="disabled"
                            wire:target="uploadMultipleFiles"
                        >
                            Cancelar
                        </button>
                        <button 
                            type="submit"
                            class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-75"
                            wire:target="uploadMultipleFiles"
                        >
                            <span wire:loading.remove wire:target="uploadMultipleFiles">
                                <i class="fas fa-cloud-upload-alt mr-1"></i> Subir {{ count($multipleFiles) }} archivos
                            </span>
                            <span wire:loading wire:target="uploadMultipleFiles">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Subiendo archivos...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Modal de crear directorio -->
    <div 
        x-show="showCreateDirModal" 
        x-cloak
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
        <div 
            class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg max-w-md w-full p-3 dark:text-zinc-100"
            @click.outside="showCreateDirModal = false"
        >
            <h2 class="text-base font-semibold mb-2">Crear directorio</h2>
            
            <div class="mb-3">
                <input 
                    type="text" 
                    wire:model.live="newDirectoryName"
                    placeholder="Nombre del directorio"
                    class="w-full text-sm px-2 py-1 border rounded dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100"
                >
                @error('newDirectoryName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            
            <div class="flex justify-end space-x-1">
                <button 
                    type="button"
                    @click="showCreateDirModal = false"
                    class="px-3 py-1 text-sm bg-gray-200 dark:bg-zinc-700 dark:text-zinc-100 rounded hover:bg-gray-300 dark:hover:bg-zinc-600 transition-colors"
                >
                    Cancelar
                </button>
                <button 
                    type="button"
                    wire:click="createDirectory"
                    @click="showCreateDirModal = false"
                    class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors"
                >
                    Crear
                </button>
            </div>
        </div>
    </div>
    
    <!-- Modal de vista previa -->
    <div 
        x-show="showPreviewModal" 
        x-cloak
        class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50"
    >
        <div 
            class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg max-w-2xl w-full p-3 dark:text-zinc-100"
            @click.outside="closePreviewAndReset()"
        >
            <div class="flex justify-between mb-2">
                <h2 class="text-base font-semibold" x-text="previewFile?.name"></h2>
                <button @click="closePreviewAndReset()" class="text-gray-500 dark:text-zinc-400 hover:text-gray-700 dark:hover:text-zinc-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="mb-3 text-center">
                <!-- Vista previa según tipo de archivo -->
                <template x-if="previewFile">
                    <!-- Imágenes -->
                    <div x-show="isImage(previewFile.extension)">
                        <img :src="previewFile.url" :alt="previewFile.name" class="max-h-80 mx-auto">
                    </div>
                    
                    <!-- Video -->
                    <div x-show="isVideo(previewFile.extension)">
                        <video controls class="max-h-80 mx-auto">
                            <source :src="previewFile.url" :type="'video/' + previewFile.extension">
                            Tu navegador no soporta la reproducción de video.
                        </video>
                    </div>
                    
                    <!-- Audio -->
                    <div x-show="isAudio(previewFile.extension)">
                        <audio controls class="w-full">
                            <source :src="previewFile.url" :type="'audio/' + previewFile.extension">
                            Tu navegador no soporta la reproducción de audio.
                        </audio>
                    </div>
                    
                    <!-- PDF -->
                    <div x-show="isPdf(previewFile.extension)">
                        <iframe :src="previewFile.url" class="w-full h-80"></iframe>
                    </div>
                    
                    <!-- Archivos comprimidos -->
                    <div x-show="isArchive(previewFile.extension)" class="text-center py-6">
                        <i class="fas fa-file-archive text-3xl text-yellow-400 mb-1"></i>
                        <p class="text-sm text-gray-500 dark:text-zinc-400">Archivo comprimido</p>
                    </div>
                    
                    <!-- Archivos no compatibles con vista previa -->
                    <div x-show="!isImage(previewFile.extension) && !isVideo(previewFile.extension) && !isAudio(previewFile.extension) && !isPdf(previewFile.extension) && !isArchive(previewFile.extension)" class="text-center py-6">
                        <i class="fas text-3xl text-gray-400 dark:text-zinc-300 mb-1" :class="getIconClass(previewFile.extension)"></i>
                        <p class="text-sm text-gray-500 dark:text-zinc-400">No hay vista previa disponible para este tipo de archivo</p>
                    </div>
                </template>
            </div>
            
            <div class="border-t border-gray-200 dark:border-zinc-700 pt-2 flex justify-between">
                <div>
                    <p class="text-xs text-gray-600 dark:text-zinc-400" x-text="'Tamaño: ' + previewFile?.size"></p>
                    <p class="text-xs text-gray-600 dark:text-zinc-400" x-text="'Tipo: ' + previewFile?.mime_type"></p>
                </div>
                
                <div class="flex space-x-1">
                    <!-- Botón para extraer archivos (sólo para archivos zip) -->
                    <button 
                        x-show="previewFile && isArchive(previewFile.extension)"
                        @click="$wire.extractArchive(previewFile.path); closePreviewAndReset()"
                        class="px-2 py-1 text-sm bg-yellow-600 text-white rounded hover:bg-yellow-700 transition-colors"
                    >
                        <i class="fas fa-file-import mr-1"></i> Extraer
                    </button>

                    <a 
                        :href="previewFile?.url" 
                        download
                        class="px-2 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors"
                        x-show="previewFile?.url"
                    >
                        <i class="fas fa-download mr-1"></i> Descargar
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal de confirmación de eliminación -->
    <div 
        x-show="confirmDelete" 
        x-cloak
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
        <div 
            class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg max-w-sm w-full p-3 dark:text-zinc-100"
            @click.outside="confirmDelete = false"
        >
            <h2 class="text-base font-semibold mb-2">Confirmar eliminación</h2>
            
            <p class="mb-3 text-sm">
                ¿Estás seguro de que deseas eliminar {{ count($selectedFiles) }} elemento(s)?
                Esta acción no se puede deshacer.
            </p>
            
            <div class="flex justify-end space-x-1">
                <button 
                    type="button"
                    @click="confirmDelete = false"
                    class="px-3 py-1 text-sm bg-gray-200 dark:bg-zinc-700 dark:text-zinc-100 rounded hover:bg-gray-300 dark:hover:bg-zinc-600 transition-colors"
                >
                    Cancelar
                </button>
                <button 
                    type="button"
                    wire:click="deleteSelected"
                    @click="confirmDelete = false"
                    class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition-colors"
                >
                    Eliminar
                </button>
            </div>
        </div>
    </div>
    
    <!-- Modal de mover archivos -->
    <div 
        x-show="$wire.movingFiles" 
        x-cloak
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
        <div 
            class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg max-w-md w-full p-3 dark:text-zinc-100"
        >
            <h2 class="text-base font-semibold mb-2">Mover {{ count($selectedFiles) }} elemento(s)</h2>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300 mb-1">
                    Selecciona el destino:
                </label>
                
                <div class="max-h-60 overflow-y-auto border rounded dark:border-zinc-600 p-2">
                    @foreach($directoryTree as $dir)
                        <div 
                            wire:click="$set('moveToPath', '{{ $dir['path'] }}')"
                            class="py-1 px-2 hover:bg-gray-100 dark:hover:bg-zinc-700 cursor-pointer rounded text-sm flex items-center {{ $moveToPath === $dir['path'] ? 'bg-blue-100 dark:bg-blue-900/20' : '' }}"
                        >
                            <i class="fas fa-folder text-yellow-400 mr-1"></i>
                            <span class="truncate">{{ $dir['full_path'] }}</span>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-2 text-xs text-gray-500 dark:text-zinc-400 flex items-center">
                    <i class="fas fa-info-circle mr-1"></i>
                    <span>Destino seleccionado: <span class="font-medium">{{ $moveToPath ? $moveToPath : 'Root' }}</span></span>
                </div>
            </div>
            
            <div class="flex justify-end space-x-1">
                <button 
                    type="button"
                    wire:click="cancelMove"
                    class="px-3 py-1 text-sm bg-gray-200 dark:bg-zinc-700 dark:text-zinc-100 rounded hover:bg-gray-300 dark:hover:bg-zinc-600 transition-colors"
                >
                    Cancelar
                </button>
                <button 
                    type="button"
                    wire:click="moveFiles"
                    class="px-3 py-1 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700 transition-colors"
                >
                    Mover
                </button>
            </div>
        </div>
    </div>
    
    <!-- Modal de Video -->
    <div 
        x-show="showVideoModal" 
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        @keydown.escape.window="closeVideoModal()"
        style="display: none;">
        
        <!-- Overlay -->
        <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity"
             @click="closeVideoModal()"></div>
        
        <!-- Modal -->
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-4xl transform overflow-hidden rounded-lg bg-white dark:bg-zinc-800 shadow-xl transition-all"
                 @click.stop>
                 
                <!-- Header -->
                <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-zinc-700">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-zinc-100 truncate" x-text="videoFile?.name || 'Video'">
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-zinc-400" x-text="'Tamaño: ' + (videoFile?.size || '')">
                        </p>
                    </div>
                    
                    <button @click="closeVideoModal()" 
                            class="ml-4 text-gray-400 hover:text-gray-600 dark:hover:text-zinc-300 transition-colors">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Video Content -->
                <div class="p-6">
                    <template x-if="videoFile">
                        <div class="relative w-full h-0 pb-[56.25%] bg-black rounded-lg overflow-hidden">
                            <video 
                                class="absolute top-0 left-0 w-full h-full"
                                controls
                                preload="metadata"
                                controlsList="nodownload"
                                disablePictureInPicture
                                oncontextmenu="return false;"
                                style="object-fit: contain;"
                                :key="videoFile.path">
                                <source :src="videoFile.url" :type="'video/' + videoFile.extension">
                                Tu navegador no soporta la reproducción de videos.
                            </video>
                        </div>
                    </template>
                </div>
                
                <!-- Footer -->
                <div class="bg-gray-50 dark:bg-zinc-700 px-6 py-3 flex justify-between items-center">
                    <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-zinc-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Usa los controles del reproductor para navegar por el video</span>
                    </div>
                    
                    <div class="flex space-x-2">
                        <template x-if="videoFile">
                            <a :href="videoFile.url" 
                               download
                               class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-zinc-600 text-sm font-medium rounded-md text-gray-700 dark:text-zinc-300 bg-white dark:bg-zinc-800 hover:bg-gray-50 dark:hover:bg-zinc-700 transition-colors">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Descargar
                            </a>
                        </template>
                        
                        <button @click="closeVideoModal()"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notificaciones con Alpine -->
    <div 
        x-data="{ 
            notifications: [],
            add(message, type = 'success') {
                const id = Date.now();
                this.notifications.push({ id, message, type });
                setTimeout(() => { this.remove(id) }, 3000);
            },
            remove(id) {
                this.notifications = this.notifications.filter(notification => notification.id !== id);
            }
        }"
        @file-uploaded.window="add($event.detail.message)"
        @directory-created.window="add($event.detail.message)"
        @files-deleted.window="add($event.detail.message)"
        @file-compressed.window="add($event.detail.message)"
        @file-extracted.window="add($event.detail.message)"
        @files-moved.window="add($event.detail.message)"
        @files-error.window="add($event.detail.message, 'error')"
        class="fixed bottom-4 right-4 z-50"
    >
        <template x-for="notification in notifications" :key="notification.id">
            <div 
                x-show="true"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-y-2"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform translate-y-2"
                :class="{
                    'bg-green-500 dark:bg-green-600': notification.type === 'success',
                    'bg-red-500 dark:bg-red-600': notification.type === 'error',
                    'bg-blue-500 dark:bg-blue-600': notification.type === 'info'
                }"
                class="mb-2 p-2 rounded text-white shadow-lg flex items-center text-xs"
            >
                <i 
                    class="fas mr-1"
                    :class="{
                        'fa-check-circle': notification.type === 'success',
                        'fa-exclamation-circle': notification.type === 'error',
                        'fa-info-circle': notification.type === 'info'
                    }"
                ></i>
                <span x-text="notification.message"></span>
                <button @click="remove(notification.id)" class="ml-2 text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </template>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:initialized', () => {
        // Usar el evento nativo de Livewire para cerrar el modal
        @this.on('close-upload-modal', () => {
            // Cerrar modal usando Alpine global
            const modalElement = document.querySelector('[x-data]');
            if (modalElement && typeof Alpine !== 'undefined') {
                Alpine.evaluate(modalElement, 'showUploadModal = false');
            }
        });
        
        // Notificación de éxito
        @this.on('file-uploaded', (event) => {
            // Mostrar notificación usando el sistema Alpine integrado
            const notificationsContainer = document.querySelector('[x-data*="notifications"]');
            if (notificationsContainer && typeof Alpine !== 'undefined') {
                Alpine.evaluate(notificationsContainer, `add('${event.message}', 'success')`);
            }
        });
    });
</script>
@endpush 