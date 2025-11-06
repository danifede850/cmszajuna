<?php

namespace App\Livewire\FileManager;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use ZipArchive;
use App\Helpers\VideoHelper;

class FileManager extends Component
{
    use WithFileUploads;

    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $fileUpload;
    public $multipleFiles = [];
    public $newDirectoryName = '';
    public $selectedFiles = [];
    public $viewMode = 'grid';
    public $sortBy = 'name';
    public $sortDirection = 'asc';
    public $searchTerm = '';
    public $disk = 'public'; // Solo almacenamiento público
    public $moveToPath = '';
    public $movingFiles = false;
    public $directoryTree = [];
    public $fileManagerMode = 'normal'; // normal o selector
    public $uploadProgress = [];
    public $uploadingMultiple = false;
    public $renamingFile = null;
    public $newFileName = '';
    public $renameMode = false;
    public $showRenameModal = false;
    
    protected $listeners = [
        'refreshFileManager' => 'refreshFiles',
        'fileDeleted' => 'refreshFiles',
        'directoryCreated' => 'refreshFiles',
    ];
    
    public function updatedSearchTerm()
    {
        \Log::info('FileManager: Búsqueda actualizada', [
            'searchTerm' => $this->searchTerm,
            'currentPath' => $this->currentPath
        ]);
        $this->refreshFiles();
    }
    
    public function performSearch()
    {
        \Log::info('FileManager: Ejecutando búsqueda', [
            'searchTerm' => $this->searchTerm,
            'currentPath' => $this->currentPath
        ]);
        $this->refreshFiles();
    }

    public function mount($path = '', $fileManagerMode = 'normal')
    {
        $this->currentPath = $path;
        $this->fileManagerMode = $fileManagerMode;
        $this->refreshFiles();
    }

    public function refreshFiles()
    {
        $this->files = [];
        $this->directories = [];
        
        try {
            $contents = Storage::disk($this->disk)->files($this->currentPath);
            $directories = Storage::disk($this->disk)->directories($this->currentPath);
            
            // Procesar archivos
            foreach ($contents as $path) {
                // Verificar que el archivo realmente existe antes de procesarlo
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                // Si estamos en modo selector, solo procesamos imágenes
                $extension = File::extension($path);
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                
                if ($this->fileManagerMode === 'selector' && !in_array(strtolower($extension), $allowedExtensions)) {
                    continue;
                }
                
                try {
                    $size = Storage::disk($this->disk)->size($path);
                    $lastModified = Storage::disk($this->disk)->lastModified($path);
                    $mimeType = '';
                    
                    try {
                        $mimeType = mime_content_type(Storage::disk($this->disk)->path($path));
                    } catch (\Exception $e) {
                        $mimeType = 'application/octet-stream';
                    }
                    
                    // Generar URL del archivo
                    $fileUrl = Storage::url($path);
                    
                    $this->files[] = [
                        'name' => basename($path),
                        'path' => $path,
                        'size' => $this->formatSize($size),
                        'last_modified' => $lastModified,
                        'extension' => $extension,
                        'mime_type' => $mimeType,
                        'url' => $fileUrl,
                    ];
                } catch (\Exception $e) {
                    // Si hay un error al procesar este archivo, lo omitimos
                    continue;
                }
            }
            
            // Procesar directorios
            foreach ($directories as $path) {
                // Verificar que el directorio realmente existe
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                $this->directories[] = [
                    'name' => basename($path),
                    'path' => $path,
                    'last_modified' => 0, // Los directorios no tienen esta propiedad directamente
                ];
            }
            
            // Aplicar filtro de búsqueda si existe
            if (!empty($this->searchTerm)) {
                $searchTerm = strtolower(trim($this->searchTerm));
                
                $this->files = array_filter($this->files, function($file) use ($searchTerm) {
                    return Str::contains(strtolower($file['name']), $searchTerm);
                });
                
                $this->directories = array_filter($this->directories, function($dir) use ($searchTerm) {
                    return Str::contains(strtolower($dir['name']), $searchTerm);
                });
            }
            
            $this->sortItems();
            
            // Limpiar cualquier archivo seleccionado que ya no existe
            if (count($this->selectedFiles) > 0) {
                $this->selectedFiles = array_filter($this->selectedFiles, function($path) {
                    // Para directorios (terminan con /)
                    if (Str::endsWith($path, '/')) {
                        $dirPath = rtrim($path, '/');
                        return Storage::disk($this->disk)->exists($dirPath);
                    }
                    
                    // Para archivos
                    return Storage::disk($this->disk)->exists($path);
                });
            }
            
        } catch (\Exception $e) {
            // Si hay un error al acceder al directorio actual, regresamos al directorio raíz
            if (!empty($this->currentPath)) {
                $this->currentPath = '';
                $this->refreshFiles();
            }
        }
    }

    protected function getFileUrl($path)
    {
        return Storage::url($path);
    }



    public function sortItems()
    {
        // Ordenar directorios
        usort($this->directories, function ($a, $b) {
            if ($this->sortBy === 'name') {
                return $this->sortDirection === 'asc' 
                    ? strcmp($a['name'], $b['name']) 
                    : strcmp($b['name'], $a['name']);
            }
            return 0;
        });
        
        // Ordenar archivos
        usort($this->files, function ($a, $b) {
            switch ($this->sortBy) {
                case 'name':
                    return $this->sortDirection === 'asc' 
                        ? strcmp($a['name'], $b['name']) 
                        : strcmp($b['name'], $a['name']);
                case 'size':
                    $sizeA = Storage::disk($this->disk)->size($a['path']);
                    $sizeB = Storage::disk($this->disk)->size($b['path']);
                    return $this->sortDirection === 'asc' 
                        ? $sizeA - $sizeB 
                        : $sizeB - $sizeA;
                case 'date':
                    return $this->sortDirection === 'asc' 
                        ? $a['last_modified'] - $b['last_modified'] 
                        : $b['last_modified'] - $a['last_modified'];
                default:
                    return 0;
            }
        });
    }
    
    public function setSort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
        $this->sortItems();
    }

    public function navigateTo($path)
    {
        $this->currentPath = $path;
        $this->selectedFiles = [];
        $this->refreshFiles();
    }

    public function goToParentDirectory()
    {
        if (empty($this->currentPath)) {
            return; // Ya estamos en el directorio raíz
        }
        
        // Si no contiene '/', estamos en un subdirectorio directo del raíz
        if (!str_contains($this->currentPath, '/')) {
            $this->navigateTo(''); // Ir al directorio raíz
            return;
        }
        
        $parentPath = Str::beforeLast($this->currentPath, '/');
        $this->navigateTo($parentPath);
    }

    public function uploadFile()
    {
        try {
            \Log::info('FileManager: Iniciando uploadFile', [
                'fileUpload_exists' => !is_null($this->fileUpload),
                'currentPath' => $this->currentPath,
                'disk' => $this->disk
            ]);
            
            // Validación más específica para videos
            $validatedData = $this->validate([
                'fileUpload' => 'required|file|max:102400', // Aumentado a 100MB para videos
            ], [
                'fileUpload.required' => 'Debes seleccionar un archivo para subir.',
                'fileUpload.file' => 'El elemento seleccionado debe ser un archivo válido.',
                'fileUpload.max' => 'El archivo no debe superar los 100MB.',
            ]);
            
            if (!$this->fileUpload) {
                \Log::error('FileManager: fileUpload es null después de validación');
                $this->addError('fileUpload', 'No se pudo procesar el archivo seleccionado.');
                return;
            }
            
            $filename = $this->fileUpload->getClientOriginalName();
            $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $path = $this->currentPath ? $this->currentPath . '/' . $filename : $filename;
            
            // Obtener información del archivo
            $mimeType = $this->fileUpload->getMimeType();
            $fileSize = $this->fileUpload->getSize();
            
            // Log para debugging
            \Log::info('Subiendo archivo', [
                'filename' => $filename,
                'extension' => $extension,
                'mime_type' => $mimeType,
                'size' => $fileSize,
                'path' => $path
            ]);
            
            // Verificar si es un video y validar el formato
            $isVideo = str_starts_with($mimeType, 'video/') || in_array($extension, ['mp4', 'webm', 'ogg', 'mov', 'avi', 'wmv', 'flv', 'm4v', 'mkv']);
            
            if ($isVideo) {
                $allowedVideoFormats = ['mp4', 'webm', 'ogg', 'mov', 'avi', 'wmv', 'flv', 'm4v', 'mkv'];
                if (!in_array($extension, $allowedVideoFormats)) {
                    $this->addError('fileUpload', 'Formato de video no soportado. Use: ' . implode(', ', $allowedVideoFormats));
                    return;
                }
                
                // Verificar tamaño específico para videos (100MB)
                if ($fileSize > 104857600) { // 100MB en bytes
                    $this->addError('fileUpload', 'Los videos no pueden superar los 100MB. Tamaño actual: ' . $this->formatSize($fileSize));
                    return;
                }
            }
            
            // Si ya existe un archivo con el mismo nombre, lo eliminamos para sobrescribirlo con el nuevo
            if (Storage::disk($this->disk)->exists($path)) {
                Storage::disk($this->disk)->delete($path);
            }
            
            // Intentar guardar el archivo
            $storedPath = $this->fileUpload->storeAs($this->currentPath, $filename, $this->disk);
            
            // Verificar que el archivo se guardó correctamente
            if (!$storedPath || !Storage::disk($this->disk)->exists($path)) {
                throw new \Exception('El archivo no se pudo guardar correctamente en: ' . $path);
            }
            
            // Verificar el tamaño del archivo guardado
            $savedSize = Storage::disk($this->disk)->size($path);
            \Log::info('Archivo guardado', [
                'stored_path' => $storedPath,
                'final_path' => $path,
                'saved_size' => $savedSize,
                'original_size' => $fileSize
            ]);
            
            // Limpiar el fileUpload después de subir correctamente
            $this->reset('fileUpload');
            $this->refreshFiles();
            
            // Notificar éxito y cerrar modal
            $message = $isVideo ? 'Video subido correctamente' : 'Archivo subido correctamente';
            $this->dispatch('file-uploaded', ['message' => $message]);
            $this->dispatch('close-upload-modal');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Re-lanzar errores de validación para que se muestren correctamente
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error al subir archivo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $this->addError('fileUpload', 'Error al subir el archivo: ' . $e->getMessage());
        }
    }

    public function uploadMultipleFiles()
    {
        try {
            $this->uploadingMultiple = true;
            $this->uploadProgress = [];
            
            $validatedData = $this->validate([
                'multipleFiles.*' => 'required|file|max:102400', // Aumentado a 100MB para videos
            ], [
                'multipleFiles.*.required' => 'Todos los archivos son requeridos.',
                'multipleFiles.*.file' => 'Todos los elementos deben ser archivos válidos.',
                'multipleFiles.*.max' => 'Ningún archivo debe superar los 100MB.',
            ]);
            
            if (empty($this->multipleFiles)) {
                $this->addError('multipleFiles', 'Debes seleccionar al menos un archivo para subir.');
                $this->uploadingMultiple = false;
                return;
            }
            
            $uploadedCount = 0;
            $errorCount = 0;
            $errorMessages = [];
            
            foreach ($this->multipleFiles as $index => $file) {
                try {
                    $filename = $file->getClientOriginalName();
                    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    $path = $this->currentPath ? $this->currentPath . '/' . $filename : $filename;
                    
                    // Obtener información del archivo
                    $mimeType = $file->getMimeType();
                    $fileSize = $file->getSize();
                    
                    // Verificar formato si es imagen (para modo selector de imágenes)
                    if ($this->fileManagerMode === 'selector') {
                        $allowedImageFormats = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                        if (!in_array($extension, $allowedImageFormats)) {
                            $errorMessages[] = "El archivo {$filename} no es una imagen válida.";
                            $errorCount++;
                            continue;
                        }
                    }
                    
                    // Verificar si es un video y validar el formato
                    $isVideo = str_starts_with($mimeType, 'video/') || in_array($extension, ['mp4', 'webm', 'ogg', 'mov', 'avi', 'wmv', 'flv', 'm4v', 'mkv']);
                    
                    if ($isVideo) {
                        $allowedVideoFormats = ['mp4', 'webm', 'ogg', 'mov', 'avi', 'wmv', 'flv', 'm4v', 'mkv'];
                        if (!in_array($extension, $allowedVideoFormats)) {
                            $errorMessages[] = "Formato de video no soportado para {$filename}. Use: " . implode(', ', $allowedVideoFormats);
                            $errorCount++;
                            continue;
                        }
                        
                        // Verificar tamaño específico para videos (100MB)
                        if ($fileSize > 104857600) { // 100MB en bytes
                            $errorMessages[] = "El video {$filename} supera los 100MB permitidos. Tamaño: " . $this->formatSize($fileSize);
                            $errorCount++;
                            continue;
                        }
                    }
                    
                    // Si ya existe un archivo con el mismo nombre, lo eliminamos para sobrescribirlo con el nuevo
                    if (Storage::disk($this->disk)->exists($path)) {
                        Storage::disk($this->disk)->delete($path);
                    }
                    
                    // Intentar guardar el archivo
                    $storedPath = $file->storeAs($this->currentPath, $filename, $this->disk);
                    
                    // Verificar que el archivo se guardó correctamente
                    if (!$storedPath || !Storage::disk($this->disk)->exists($path)) {
                        throw new \Exception('El archivo no se pudo guardar correctamente');
                    }
                    
                    $uploadedCount++;
                    $this->uploadProgress[$index] = 100;
                    
                } catch (\Exception $e) {
                    $errorMessages[] = "Error al subir {$filename}: " . $e->getMessage();
                    $errorCount++;
                }
            }
            
            // Limpiar los archivos después de subir
            $this->reset(['multipleFiles', 'uploadProgress']);
            $this->uploadingMultiple = false;
            $this->refreshFiles();
            
            // Mostrar mensajes de resultado
            if ($uploadedCount > 0) {
                $successMessage = "Se subieron correctamente {$uploadedCount} archivo(s).";
                if ($errorCount > 0) {
                    $successMessage .= " {$errorCount} archivo(s) tuvieron errores.";
                }
                $this->dispatch('files-uploaded', ['message' => $successMessage]);
            }
            
            if (!empty($errorMessages)) {
                foreach ($errorMessages as $errorMessage) {
                    $this->addError('multipleFiles', $errorMessage);
                }
            }
            
            // Cerrar modal si todo salió bien
            if ($errorCount === 0) {
                $this->dispatch('close-upload-modal');
            }
            
        } catch (\Exception $e) {
            $this->uploadingMultiple = false;
            $this->addError('multipleFiles', 'Error general al subir archivos: ' . $e->getMessage());
        }
    }

    public function createDirectory()
    {
        $this->validate([
            'newDirectoryName' => 'required|min:1|max:255',
        ]);
        
        $path = $this->currentPath ? $this->currentPath . '/' . $this->newDirectoryName : $this->newDirectoryName;
        
        if (!Storage::disk($this->disk)->exists($path)) {
            Storage::disk($this->disk)->makeDirectory($path);
            $this->reset('newDirectoryName');
            $this->refreshFiles();
            $this->dispatch('directory-created', ['message' => 'Directorio creado correctamente']);
        } else {
            session()->flash('error', 'Ya existe un directorio con ese nombre');
        }
    }

    public function deleteSelected()
    {
        foreach ($this->selectedFiles as $path) {
            if (Storage::disk($this->disk)->exists($path)) {
                if (Str::endsWith($path, '/')) {
                    Storage::disk($this->disk)->deleteDirectory($path);
                } else {
                    Storage::disk($this->disk)->delete($path);
                }
            }
        }
        
        $this->selectedFiles = [];
        $this->refreshFiles();
        $this->dispatch('files-deleted', ['message' => 'Elementos eliminados correctamente']);
    }

    public function toggleSelect($path, $isDirectory = false)
    {
        $fullPath = $isDirectory ? $path . '/' : $path;
        
        if (in_array($fullPath, $this->selectedFiles)) {
            $this->selectedFiles = array_diff($this->selectedFiles, [$fullPath]);
        } else {
            $this->selectedFiles[] = $fullPath;
        }
    }

    public function selectAll()
    {
        $this->selectedFiles = [];
        
        foreach ($this->directories as $directory) {
            $this->selectedFiles[] = $directory['path'] . '/';
        }
        
        foreach ($this->files as $file) {
            $this->selectedFiles[] = $file['path'];
        }
    }

    public function clearSelection()
    {
        $this->selectedFiles = [];
    }

    public function getFilePreview($file)
    {
        $extension = strtolower(File::extension($file['path']));
        
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            return [
                'type' => 'image',
                'url' => $file['url'],
            ];
        } elseif (in_array($extension, ['mp4', 'webm', 'ogg', 'mov', 'avi', 'wmv'])) {
            return [
                'type' => 'video',
                'url' => $file['url'],
            ];
        } elseif (in_array($extension, ['mp3', 'wav'])) {
            return [
                'type' => 'audio',
                'url' => $file['url'],
            ];
        } elseif (in_array($extension, ['pdf'])) {
            return [
                'type' => 'pdf',
                'url' => $file['url'],
            ];
        } elseif (in_array($extension, ['txt', 'html', 'css', 'js', 'json'])) {
            return [
                'type' => 'text',
                'content' => Storage::disk($this->disk)->get($file['path']),
            ];
        } else {
            return [
                'type' => 'other',
                'url' => $file['url'],
            ];
        }
    }

    protected function formatSize($size)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }
        
        return round($size, 2) . ' ' . $units[$i];
    }


    
    public function toggleViewMode()
    {
        $this->viewMode = $this->viewMode === 'grid' ? 'list' : 'grid';
    }

    public function compressFiles()
    {
        if (empty($this->selectedFiles)) {
            $this->dispatch('files-error', ['message' => 'Selecciona al menos un archivo para comprimir']);
            return;
        }

        $zipName = 'compressed_' . time() . '.zip';
        $zipPath = $this->currentPath ? $this->currentPath . '/' . $zipName : $zipName;
        $fullZipPath = Storage::disk($this->disk)->path($zipPath);
        
        $zip = new ZipArchive();
        
        if ($zip->open($fullZipPath, ZipArchive::CREATE) === true) {
            $basePath = Storage::disk($this->disk)->path('');
            
            foreach ($this->selectedFiles as $path) {
                $realPath = Storage::disk($this->disk)->path($path);
                $relativeName = basename($path);
                
                // Si es un directorio (termina con '/')
                if (Str::endsWith($path, '/')) {
                    $allFiles = $this->getAllFilesInDirectory($path);
                    foreach ($allFiles as $file) {
                        $relativeFilePath = Str::substr($file, Str::length($this->currentPath) + 1);
                        $fullFilePath = Storage::disk($this->disk)->path($file);
                        $zip->addFile($fullFilePath, $relativeFilePath);
                    }
                } else {
                    $zip->addFile($realPath, $relativeName);
                }
            }
            
            $zip->close();
            
            $this->selectedFiles = [];
            $this->refreshFiles();
            $this->dispatch('file-compressed', ['message' => 'Archivos comprimidos correctamente']);
        } else {
            $this->dispatch('files-error', ['message' => 'Error al crear archivo ZIP']);
        }
    }
    
    protected function getAllFilesInDirectory($dir)
    {
        $dir = rtrim($dir, '/');
        $files = [];
        
        $dirContents = Storage::disk($this->disk)->files($dir);
        $files = array_merge($files, $dirContents);
        
        $directories = Storage::disk($this->disk)->directories($dir);
        foreach ($directories as $directory) {
            $dirFiles = $this->getAllFilesInDirectory($directory);
            $files = array_merge($files, $dirFiles);
        }
        
        return $files;
    }
    
    public function extractArchive($path)
    {
        $extension = strtolower(File::extension($path));
        
        if (!in_array($extension, ['zip'])) {
            $this->dispatch('files-error', ['message' => 'Sólo se pueden extraer archivos ZIP']);
            return;
        }
        
        $fullZipPath = Storage::disk($this->disk)->path($path);
        $extractToPath = Storage::disk($this->disk)->path($this->currentPath);
        
        $zip = new ZipArchive();
        
        if ($zip->open($fullZipPath) === true) {
            $zip->extractTo($extractToPath);
            $zip->close();
            
            $this->refreshFiles();
            $this->dispatch('file-extracted', ['message' => 'Archivo extraído correctamente']);
        } else {
            $this->dispatch('files-error', ['message' => 'Error al extraer archivo ZIP']);
        }
    }

    public function startMovingFiles()
    {
        if (empty($this->selectedFiles)) {
            $this->dispatch('files-error', ['message' => 'Selecciona al menos un archivo para mover']);
            return;
        }
        
        $this->movingFiles = true;
        $this->moveToPath = $this->currentPath;
        $this->buildDirectoryTree();
    }
    
    protected function buildDirectoryTree()
    {
        $this->directoryTree = [];
        $this->addDirectoryToTree('', 'Root');
        
        $allDirectories = Storage::disk($this->disk)->allDirectories();
        sort($allDirectories);
        
        foreach ($allDirectories as $dir) {
            $dirName = basename($dir);
            $this->addDirectoryToTree($dir, $dirName);
        }
    }
    
    protected function addDirectoryToTree($path, $name)
    {
        // No añadir a destinos posibles los directorios que están seleccionados para mover
        foreach ($this->selectedFiles as $selectedPath) {
            if (Str::endsWith($selectedPath, '/') && ($path == rtrim($selectedPath, '/') || Str::startsWith($path, rtrim($selectedPath, '/').'/'))) {
                return; // No añadir este directorio porque está seleccionado o es subdirectorio de uno seleccionado
            }
        }
        
        $this->directoryTree[] = [
            'path' => $path,
            'name' => $name,
            'full_path' => $path ? $path : '/',
        ];
    }
    
    public function moveFiles()
    {
        if (empty($this->selectedFiles)) {
            $this->dispatch('files-error', ['message' => 'No hay archivos seleccionados para mover']);
            return;
        }
        
        $destinationExists = true;
        if (!empty($this->moveToPath)) {
            // Verificar si el destino existe
            if (!Storage::disk($this->disk)->exists($this->moveToPath) && !empty($this->moveToPath)) {
                $destinationExists = Storage::disk($this->disk)->makeDirectory($this->moveToPath);
            }
        }
        
        if (!$destinationExists) {
            $this->dispatch('files-error', ['message' => 'No se pudo crear el directorio de destino']);
            return;
        }
        
        $movedCount = 0;
        
        foreach ($this->selectedFiles as $path) {
            $baseName = basename(rtrim($path, '/'));
            $newPath = empty($this->moveToPath) ? $baseName : $this->moveToPath . '/' . $baseName;
            
            // Verificar si el archivo/directorio ya existe en el destino
            if (Storage::disk($this->disk)->exists($newPath) || Storage::disk($this->disk)->exists($newPath.'/')) {
                if (Str::endsWith($path, '/')) {
                    $baseName = $baseName . '_' . time(); // Añadir timestamp para evitar duplicados
                    $newPath = empty($this->moveToPath) ? $baseName : $this->moveToPath . '/' . $baseName;
                } else {
                    $pathInfo = pathinfo($baseName);
                    $extension = isset($pathInfo['extension']) ? '.' . $pathInfo['extension'] : '';
                    $fileName = isset($pathInfo['filename']) ? $pathInfo['filename'] : $baseName;
                    $baseName = $fileName . '_' . time() . $extension;
                    $newPath = empty($this->moveToPath) ? $baseName : $this->moveToPath . '/' . $baseName;
                }
            }
            
            try {
                if (Str::endsWith($path, '/')) {
                    // Es un directorio
                    $dirPath = rtrim($path, '/');
                    
                    // Mover todos los archivos del directorio
                    $allFiles = $this->getAllFilesInDirectory($dirPath);
                    foreach ($allFiles as $file) {
                        $relativePath = Str::after($file, $dirPath . '/');
                        $fileDestination = $newPath . '/' . $relativePath;
                        
                        // Crear directorio destino si no existe
                        $fileDestDir = dirname($fileDestination);
                        if (!Storage::disk($this->disk)->exists($fileDestDir)) {
                            Storage::disk($this->disk)->makeDirectory($fileDestDir);
                        }
                        
                        // Copiar archivo y luego eliminar el original
                        Storage::disk($this->disk)->copy($file, $fileDestination);
                    }
                    
                    // Eliminar directorio original y sus subdirectorios
                    Storage::disk($this->disk)->deleteDirectory($dirPath);
                    $movedCount++;
                } else {
                    // Es un archivo
                    Storage::disk($this->disk)->copy($path, $newPath);
                    Storage::disk($this->disk)->delete($path);
                    $movedCount++;
                }
            } catch (\Exception $e) {
                continue; // Continuar con el siguiente archivo si hay error
            }
        }
        
        $this->selectedFiles = [];
        $this->movingFiles = false;
        $this->refreshFiles();
        
        if ($movedCount > 0) {
            $this->dispatch('files-moved', ['message' => $movedCount . ' elemento(s) movido(s) correctamente']);
        } else {
            $this->dispatch('files-error', ['message' => 'No se pudo mover ningún elemento']);
        }
    }
    
    public function cancelMove()
    {
        $this->movingFiles = false;
        $this->moveToPath = '';
        $this->directoryTree = [];
    }

    public function selectFileForEditor($filePath)
    {
        if ($this->fileManagerMode === 'selector') {
            $fileUrl = $this->getFileUrl($filePath);
            $this->dispatch('image-selected', imagePath: $fileUrl);
        }
    }

    public function toggleRenameMode()
    {
        $this->renameMode = !$this->renameMode;
        if (!$this->renameMode) {
            $this->cancelRename();
        }
    }

    public function startRename($filePath, $isDirectory = false)
    {
        \Log::info('RENAME: Abriendo modal', ['path' => $filePath, 'isDirectory' => $isDirectory]);
        
        $this->renamingFile = [
            'path' => $filePath,
            'is_directory' => $isDirectory,
            'name' => basename(rtrim($filePath, '/'))
        ];
        $this->newFileName = $this->renamingFile['name'];
        $this->showRenameModal = true;
        
        \Log::info('RENAME: Modal abierto', ['showModal' => $this->showRenameModal, 'newFileName' => $this->newFileName]);
    }

    public function cancelRename()
    {
        $this->renamingFile = null;
        $this->newFileName = '';
        $this->showRenameModal = false;
    }

    public function confirmRename()
    {
        \Log::info('RENAME: Iniciando', ['file' => $this->renamingFile['path'] ?? 'null', 'newName' => $this->newFileName]);
        
        if (!$this->renamingFile || empty($this->newFileName)) {
            \Log::info('RENAME: Cancelado - datos vacíos');
            return;
        }

        $oldPath = $this->renamingFile['path'];
        $newPath = $this->newFileName;
        
        \Log::info('RENAME: Intentando', ['from' => $oldPath, 'to' => $newPath]);

        try {
            if (Storage::disk($this->disk)->exists($oldPath)) {
                // Verificar si el destino ya existe
                if (Storage::disk($this->disk)->exists($newPath)) {
                    \Log::error('RENAME: Destino ya existe', ['newPath' => $newPath]);
                    $this->dispatch('files-error', ['message' => 'Ya existe un archivo o carpeta con ese nombre']);
                    return;
                }
                
                // Usar PHP nativo que funciona tanto para archivos como directorios
                $fullOldPath = Storage::disk($this->disk)->path($oldPath);
                $fullNewPath = Storage::disk($this->disk)->path($newPath);
                
                \Log::info('RENAME: Rutas completas', ['old' => $fullOldPath, 'new' => $fullNewPath]);
                
                if (rename($fullOldPath, $fullNewPath)) {
                    \Log::info('RENAME: ¡Éxito con PHP nativo!');
                    $this->dispatch('files-moved', ['message' => 'Renombrado correctamente']);
                    $this->renamingFile = null;
                    $this->newFileName = '';
                    $this->showRenameModal = false;
                    $this->refreshFiles();
                } else {
                    \Log::error('RENAME: PHP rename() falló');
                    $this->dispatch('files-error', ['message' => 'Error al renombrar']);
                }
            } else {
                \Log::error('RENAME: Archivo no existe', ['path' => $oldPath]);
                $this->dispatch('files-error', ['message' => 'El archivo no existe']);
            }
            
        } catch (\Exception $e) {
            \Log::error('RENAME: Excepción', ['error' => $e->getMessage()]);
            $this->dispatch('files-error', ['message' => 'Error: ' . $e->getMessage()]);
        }
    }

    private function renameDirectory($oldPath, $newPath)
    {
        // Obtener todos los archivos del directorio
        $allFiles = $this->getAllFilesInDirectory($oldPath);
        
        // Crear el nuevo directorio
        Storage::disk($this->disk)->makeDirectory($newPath);
        
        // Mover todos los archivos
        foreach ($allFiles as $file) {
            $relativePath = Str::after($file, $oldPath . '/');
            $fileDestination = $newPath . '/' . $relativePath;
            
            // Crear directorio destino si no existe
            $fileDestDir = dirname($fileDestination);
            if (!Storage::disk($this->disk)->exists($fileDestDir)) {
                Storage::disk($this->disk)->makeDirectory($fileDestDir);
            }
            
            // Mover archivo
            Storage::disk($this->disk)->move($file, $fileDestination);
        }
        
        // Eliminar directorio original
        Storage::disk($this->disk)->deleteDirectory($oldPath);
    }


    public function render()
    {
        return view('livewire.file-manager.file-manager');
    }
} 