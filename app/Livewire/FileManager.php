<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Services\FileManagerService;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Exception;

class FileManager extends Component
{
    use WithFileUploads;

    // Propiedades de estado
    public ?string $currentDirectory = '';
    public ?string $parentDirectory = null;
    public array $breadcrumbs = [];
    public array $files = [];
    public string $disk = 'public';
    public array $disks = ['public', 'local'];
    
    // Propiedades para operaciones
    public $uploadedFiles = [];
    public ?string $newDirectoryName = null;
    public ?string $selectedItem = null;
    public ?string $selectedItemType = null;
    public ?string $newName = null;
    public ?string $moveDestination = null;
    public array $itemsToMove = [];
    
    // Propiedades para ordenación
    public string $sortField = 'name';
    public string $sortDirection = 'asc';
    
    // Mensajes
    public ?string $successMessage = null;
    public ?string $errorMessage = null;

    protected FileManagerService $fileManagerService;

    public function boot(FileManagerService $fileManagerService)
    {
        $this->fileManagerService = $fileManagerService;
    }

    public function mount(string $disk = 'public', string $directory = '')
    {
        $this->disk = $disk;
        $this->currentDirectory = $directory;
        $this->fileManagerService->setDisk($this->disk);
        $this->loadFiles();
        $this->updateBreadcrumbs();
    }

    public function render()
    {
        return view('livewire.file-manager');
    }

    public function loadFiles(): void
    {
        try {
            $this->files = $this->fileManagerService->getFiles($this->currentDirectory);
            $this->sortFiles();
            $this->updateParentDirectory();
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function changeDisk(string $disk): void
    {
        $this->disk = $disk;
        $this->fileManagerService->setDisk($disk);
        $this->currentDirectory = '';
        $this->loadFiles();
        $this->updateBreadcrumbs();
    }

    public function navigateToDirectory(string $directory): void
    {
        $this->currentDirectory = $directory;
        $this->loadFiles();
        $this->updateBreadcrumbs();
        $this->resetMessages();
    }

    public function navigateUp(): void
    {
        if ($this->parentDirectory !== null) {
            $this->currentDirectory = $this->parentDirectory;
            $this->loadFiles();
            $this->updateBreadcrumbs();
        }
    }

    public function uploadFiles(): void
    {
        $this->resetMessages();
        
        if (empty($this->uploadedFiles)) {
            $this->errorMessage = 'No se han seleccionado archivos para subir.';
            return;
        }

        try {
            foreach ($this->uploadedFiles as $file) {
                $this->fileManagerService->uploadFile($file, $this->currentDirectory);
            }
            
            $this->successMessage = 'Archivos subidos correctamente.';
            $this->uploadedFiles = [];
            $this->loadFiles();
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function createDirectory(): void
    {
        $this->resetMessages();
        
        if (empty($this->newDirectoryName)) {
            $this->errorMessage = 'El nombre del directorio no puede estar vacío.';
            return;
        }

        try {
            $path = empty($this->currentDirectory) 
                ? $this->newDirectoryName 
                : $this->currentDirectory . '/' . $this->newDirectoryName;
                
            $result = $this->fileManagerService->createDirectory($path);
            
            if ($result) {
                $this->successMessage = "Directorio '{$this->newDirectoryName}' creado correctamente.";
                $this->newDirectoryName = null;
                $this->loadFiles();
            } else {
                $this->errorMessage = "No se pudo crear el directorio '{$this->newDirectoryName}'.";
            }
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function deleteItem(): void
    {
        $this->resetMessages();
        
        if (empty($this->selectedItem)) {
            return;
        }

        try {
            $result = $this->fileManagerService->delete($this->selectedItem);
            
            if ($result) {
                $this->successMessage = "Item eliminado correctamente.";
                $this->loadFiles();
            } else {
                $this->errorMessage = "No se pudo eliminar el item.";
            }
            
            $this->selectedItem = null;
            $this->selectedItemType = null;
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function renameItem(): void
    {
        $this->resetMessages();
        
        if (empty($this->selectedItem) || empty($this->newName)) {
            $this->errorMessage = "El nuevo nombre no puede estar vacío.";
            return;
        }

        try {
            $result = $this->fileManagerService->rename($this->selectedItem, $this->newName);
            
            if ($result) {
                $this->successMessage = "Item renombrado correctamente.";
                $this->loadFiles();
            } else {
                $this->errorMessage = "No se pudo renombrar el item.";
            }
            
            $this->selectedItem = null;
            $this->selectedItemType = null;
            $this->newName = null;
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function selectItem(string $path, string $type): void
    {
        $this->selectedItem = $path;
        $this->selectedItemType = $type;
        $this->newName = basename($path);
    }

    public function deleteSelected(array $items): void
    {
        $this->resetMessages();
        
        if (empty($items)) {
            $this->errorMessage = "No hay elementos seleccionados para eliminar.";
            return;
        }

        try {
            $deleted = 0;
            $errors = 0;
            
            foreach ($items as $path) {
                $result = $this->fileManagerService->delete($path);
                
                if ($result) {
                    $deleted++;
                } else {
                    $errors++;
                }
            }
            
            if ($deleted > 0) {
                $this->successMessage = "{$deleted} elemento(s) eliminado(s) correctamente.";
                if ($errors > 0) {
                    $this->successMessage .= " {$errors} elemento(s) no se pudieron eliminar.";
                }
                $this->loadFiles();
            } elseif ($errors > 0) {
                $this->errorMessage = "No se pudieron eliminar los elementos seleccionados.";
            }
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function getFileUrl(string $path): string
    {
        return $this->fileManagerService->getFileUrl($path);
    }

    protected function updateParentDirectory(): void
    {
        if (empty($this->currentDirectory)) {
            $this->parentDirectory = null;
            return;
        }

        $parts = explode('/', $this->currentDirectory);
        array_pop($parts);
        $this->parentDirectory = implode('/', $parts);
    }

    protected function updateBreadcrumbs(): void
    {
        $this->breadcrumbs = [];
        
        if (empty($this->currentDirectory)) {
            return;
        }
        
        $parts = explode('/', $this->currentDirectory);
        $path = '';
        
        foreach ($parts as $part) {
            $path = empty($path) ? $part : $path . '/' . $part;
            $this->breadcrumbs[] = [
                'name' => $part,
                'path' => $path
            ];
        }
    }

    protected function resetMessages(): void
    {
        $this->successMessage = null;
        $this->errorMessage = null;
    }

    public function getMoveDestinations(): array
    {
        $destinations = [];
        $destinations[''] = '/ (Raíz)';
        
        // Obtener todas las carpetas
        $allFiles = $this->fileManagerService->getAllDirectories();
        
        foreach ($allFiles as $directory) {
            // Evitar la carpeta actual
            if ($directory === $this->currentDirectory) {
                continue;
            }
            
            // Formatear el nombre para mostrar
            $displayName = $directory === '' ? '/ (Raíz)' : $directory;
            $destinations[$directory] = $displayName;
        }
        
        return $destinations;
    }

    public function prepareMove(array $items): void
    {
        $this->resetMessages();
        $this->itemsToMove = $items;
        $this->moveDestination = '';
    }
    
    public function moveItems(): void
    {
        $this->resetMessages();
        
        if (empty($this->itemsToMove)) {
            $this->errorMessage = "No hay elementos seleccionados para mover.";
            return;
        }
        
        if ($this->moveDestination === null) {
            $this->errorMessage = "Debes seleccionar un destino.";
            return;
        }
        
        try {
            $moved = 0;
            $errors = 0;
            
            foreach ($this->itemsToMove as $path) {
                $basename = basename($path);
                $destination = $this->moveDestination === '' 
                    ? $basename 
                    : $this->moveDestination . '/' . $basename;
                
                // Evitar mover una carpeta dentro de sí misma
                if (str_starts_with($destination, $path . '/')) {
                    $errors++;
                    continue;
                }
                
                $result = $this->fileManagerService->move($path, $destination);
                
                if ($result) {
                    $moved++;
                } else {
                    $errors++;
                }
            }
            
            if ($moved > 0) {
                $this->successMessage = "{$moved} elemento(s) movido(s) correctamente.";
                if ($errors > 0) {
                    $this->successMessage .= " {$errors} elemento(s) no se pudieron mover.";
                }
                $this->loadFiles();
            } elseif ($errors > 0) {
                $this->errorMessage = "No se pudieron mover los elementos seleccionados.";
            }
            
            $this->itemsToMove = [];
            $this->moveDestination = null;
        } catch (Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function sortFiles(): void
    {
        // Estabilizar la ordenación manteniendo las carpetas siempre arriba
        usort($this->files, function ($a, $b) {
            // Si uno es directorio y otro es archivo, el directorio va primero
            if ($a['type'] === 'directory' && $b['type'] !== 'directory') {
                return -1;
            }
            if ($a['type'] !== 'directory' && $b['type'] === 'directory') {
                return 1;
            }
            
            // Si ambos son del mismo tipo, ordenar según el campo y dirección elegidos
            $aValue = $a[$this->sortField] ?? '';
            $bValue = $b[$this->sortField] ?? '';
            
            // Manejo especial para algunos campos
            if ($this->sortField === 'size' && is_numeric($aValue) && is_numeric($bValue)) {
                return $this->sortDirection === 'asc' 
                    ? $aValue <=> $bValue 
                    : $bValue <=> $aValue;
            }
            
            if ($this->sortField === 'last_modified') {
                return $this->sortDirection === 'asc' 
                    ? $aValue <=> $bValue 
                    : $bValue <=> $aValue;
            }
            
            // Ordenación de cadenas por defecto, case-insensitive
            return $this->sortDirection === 'asc' 
                ? strcasecmp($aValue, $bValue) 
                : strcasecmp($bValue, $aValue);
        });
    }
    
    public function sortBy(string $field): void
    {
        // Si hacemos clic en el campo que ya está ordenado, cambiamos la dirección
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            // De lo contrario, cambiamos el campo y ponemos la dirección en asc
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        
        // Ordenar los archivos actuales
        $this->sortFiles();
    }
} 