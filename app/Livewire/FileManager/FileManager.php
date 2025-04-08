<?php

namespace App\Livewire\FileManager;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use ZipArchive;

class FileManager extends Component
{
    use WithFileUploads;

    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $fileUpload;
    public $newDirectoryName = '';
    public $selectedFiles = [];
    public $viewMode = 'grid';
    public $sortBy = 'name';
    public $sortDirection = 'asc';
    public $searchTerm = '';
    public $disk = 'public';
    
    protected $listeners = [
        'refreshFileManager' => 'refreshFiles',
        'fileDeleted' => 'refreshFiles',
        'directoryCreated' => 'refreshFiles',
    ];

    public function mount($path = '')
    {
        $this->currentPath = $path;
        $this->refreshFiles();
    }

    public function refreshFiles()
    {
        $this->files = [];
        $this->directories = [];
        
        $contents = Storage::disk($this->disk)->files($this->currentPath);
        $directories = Storage::disk($this->disk)->directories($this->currentPath);
        
        // Procesar archivos
        foreach ($contents as $path) {
            $mimeType = '';
            try {
                $mimeType = mime_content_type(Storage::disk($this->disk)->path($path));
            } catch (\Exception $e) {
                $mimeType = 'application/octet-stream';
            }
            
            $this->files[] = [
                'name' => basename($path),
                'path' => $path,
                'size' => $this->formatSize(Storage::disk($this->disk)->size($path)),
                'last_modified' => Storage::disk($this->disk)->lastModified($path),
                'extension' => File::extension($path),
                'mime_type' => $mimeType,
                'url' => $this->getFileUrl($path),
            ];
        }
        
        // Procesar directorios
        foreach ($directories as $path) {
            $this->directories[] = [
                'name' => basename($path),
                'path' => $path,
                'last_modified' => 0, // Los directorios no tienen esta propiedad directamente
            ];
        }
        
        $this->sortItems();
    }

    protected function getFileUrl($path)
    {
        if ($this->disk === 'public') {
            return asset('storage/' . $path);
        }
        
        // Para otros discos, simplemente devolvemos una cadena vacía
        // ya que no todos los drivers soportan generación de URLs
        return '';
    }

    public function changeDisk($disk)
    {
        $this->disk = $disk;
        $this->currentPath = '';
        $this->refreshFiles();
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
            return;
        }
        
        $parentPath = Str::beforeLast($this->currentPath, '/');
        $this->navigateTo($parentPath);
    }

    public function uploadFile()
    {
        $this->validate([
            'fileUpload' => 'required|file|max:10240', // 10MB máximo
        ]);
        
        $filename = $this->fileUpload->getClientOriginalName();
        $path = $this->currentPath ? $this->currentPath . '/' . $filename : $filename;
        
        // Si ya existe un archivo con el mismo nombre, añadimos un timestamp
        if (Storage::disk($this->disk)->exists($path)) {
            $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $filename = $nameWithoutExt . '_' . time() . '.' . $extension;
            $path = $this->currentPath ? $this->currentPath . '/' . $filename : $filename;
        }
        
        $this->fileUpload->storeAs($this->currentPath, $filename, $this->disk);
        
        $this->reset('fileUpload');
        $this->refreshFiles();
        $this->dispatch('file-uploaded', ['message' => 'Archivo subido correctamente']);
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
        } elseif (in_array($extension, ['mp4', 'webm', 'ogg'])) {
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

    public function search()
    {
        $this->refreshFiles();
        
        if (!empty($this->searchTerm)) {
            $this->files = array_filter($this->files, function($file) {
                return Str::contains(strtolower($file['name']), strtolower($this->searchTerm));
            });
            
            $this->directories = array_filter($this->directories, function($dir) {
                return Str::contains(strtolower($dir['name']), strtolower($this->searchTerm));
            });
        }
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

    public function render()
    {
        return view('livewire.file-manager.file-manager');
    }
} 