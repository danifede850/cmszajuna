<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Exception;

class FileManagerService
{
    /**
     * Disco de almacenamiento predeterminado
     */
    protected string $disk;

    /**
     * Constructor
     */
    public function __construct(string $disk = 'public')
    {
        $this->disk = $disk;
    }

    /**
     * Cambiar el disco de almacenamiento
     */
    public function setDisk(string $disk): self
    {
        $this->disk = $disk;
        return $this;
    }

    /**
     * Obtener el listado de archivos en un directorio
     */
    public function getFiles(string $directory = ''): array
    {
        try {
            $files = Storage::disk($this->disk)->files($directory);
            $directories = Storage::disk($this->disk)->directories($directory);
            
            $result = [];
            
            // Procesar directorios
            foreach ($directories as $dir) {
                $result[] = [
                    'name' => basename($dir),
                    'path' => $dir,
                    'type' => 'directory',
                    'size' => 0,
                    'last_modified' => Storage::disk($this->disk)->lastModified($dir),
                ];
            }
            
            // Procesar archivos
            foreach ($files as $file) {
                $result[] = [
                    'name' => basename($file),
                    'path' => $file,
                    'type' => 'file',
                    'mime_type' => Storage::disk($this->disk)->mimeType($file),
                    'size' => Storage::disk($this->disk)->size($file),
                    'last_modified' => Storage::disk($this->disk)->lastModified($file),
                    'url' => $this->getFileUrl($file),
                ];
            }
            
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error al obtener archivos: " . $e->getMessage());
        }
    }

    /**
     * Subir un archivo
     */
    public function uploadFile(UploadedFile $file, string $directory = ''): array
    {
        try {
            $filename = $this->generateUniqueFilename($file->getClientOriginalName());
            $path = $file->storeAs($directory, $filename, $this->disk);
            
            return [
                'name' => $filename,
                'path' => $path,
                'type' => 'file',
                'mime_type' => Storage::disk($this->disk)->mimeType($path),
                'size' => Storage::disk($this->disk)->size($path),
                'last_modified' => Storage::disk($this->disk)->lastModified($path),
                'url' => $this->getFileUrl($path),
            ];
        } catch (Exception $e) {
            throw new Exception("Error al subir archivo: " . $e->getMessage());
        }
    }

    /**
     * Eliminar un archivo o directorio
     */
    public function delete(string $path): bool
    {
        try {
            if (!Storage::disk($this->disk)->exists($path)) {
                return false;
            }

            $isDirectory = Storage::disk($this->disk)->directoryExists($path);
            
            if ($isDirectory) {
                return Storage::disk($this->disk)->deleteDirectory($path);
            } else {
                return Storage::disk($this->disk)->delete($path);
            }
        } catch (Exception $e) {
            throw new Exception("Error al eliminar: " . $e->getMessage());
        }
    }

    /**
     * Crear un directorio
     */
    public function createDirectory(string $path): bool
    {
        try {
            return Storage::disk($this->disk)->makeDirectory($path);
        } catch (Exception $e) {
            throw new Exception("Error al crear directorio: " . $e->getMessage());
        }
    }

    /**
     * Renombrar un archivo o directorio
     */
    public function rename(string $path, string $newName): bool
    {
        try {
            $directory = dirname($path);
            $newPath = ($directory === '.') 
                ? $newName 
                : $directory . '/' . $newName;
                
            return Storage::disk($this->disk)->move($path, $newPath);
        } catch (Exception $e) {
            throw new Exception("Error al renombrar: " . $e->getMessage());
        }
    }

    /**
     * Obtener la URL de un archivo
     */
    public function getFileUrl(string $path): string
    {
        try {
            return Storage::disk($this->disk)->url($path);
        } catch (Exception $e) {
            throw new Exception("Error al obtener URL: " . $e->getMessage());
        }
    }

    /**
     * Generar un nombre de archivo único
     */
    protected function generateUniqueFilename(string $originalFilename): string
    {
        $extension = pathinfo($originalFilename, PATHINFO_EXTENSION);
        $name = pathinfo($originalFilename, PATHINFO_FILENAME);
        $name = Str::slug($name);
        
        return $name . '_' . time() . '.' . $extension;
    }

    public function getAllDirectories(): array
    {
        try {
            $directories = [''];  // Raíz
            $this->scanDirectories('', $directories);
            return $directories;
        } catch (Exception $e) {
            throw new Exception("Error al obtener directorios: " . $e->getMessage());
        }
    }
    
    private function scanDirectories(string $path, array &$directories): void
    {
        $contents = Storage::disk($this->disk)->directories($path);
        
        foreach ($contents as $dir) {
            $directories[] = $dir;
            $this->scanDirectories($dir, $directories);
        }
    }
    
    public function move(string $source, string $destination): bool
    {
        try {
            // Verificar si el origen existe
            if (!Storage::disk($this->disk)->exists($source)) {
                return false;
            }
            
            // Verificar si el destino ya existe
            if (Storage::disk($this->disk)->exists($destination)) {
                return false;
            }
            
            // Es un directorio
            if (Storage::disk($this->disk)->directoryExists($source)) {
                // Crear directorio destino
                Storage::disk($this->disk)->makeDirectory($destination);
                
                // Copiar todos los archivos
                foreach (Storage::disk($this->disk)->files($source) as $file) {
                    $fileName = basename($file);
                    Storage::disk($this->disk)->copy($file, $destination . '/' . $fileName);
                }
                
                // Copiar subdirectorios recursivamente
                foreach (Storage::disk($this->disk)->directories($source) as $dir) {
                    $dirName = basename($dir);
                    $this->move($dir, $destination . '/' . $dirName);
                }
                
                // Eliminar directorio original
                return Storage::disk($this->disk)->deleteDirectory($source);
            } 
            // Es un archivo
            else {
                return Storage::disk($this->disk)->move($source, $destination);
            }
        } catch (Exception $e) {
            throw new Exception("Error al mover: " . $e->getMessage());
        }
    }
} 