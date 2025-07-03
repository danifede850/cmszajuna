<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUpload
{
    /**
     * Guarda un archivo usando su nombre original. Si ya existe en el disco, se sobrescribe.
     *
     * @param UploadedFile $file  Archivo a almacenar (puede ser TemporaryUploadedFile de Livewire)
     * @param string       $folder Carpeta dentro del disco. Ej: "images" (sin / inicial ni final)
     * @param string       $disk   Disco de Laravel. Ej: "public"
     *
     * @return string Ruta relativa donde quedó guardado (igual que storeAs)
     */
    public static function storeWithOriginalName(UploadedFile $file, string $folder = '', string $disk = 'public'): ?string
    {
        try {
            if (!$file->isValid()) {
                throw new \Exception('El archivo no es válido o está corrupto.');
            }

            $filename = $file->getClientOriginalName();
            
            // Sanitizar el nombre del archivo
            $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
            
            $path = $folder ? $folder . '/' . $filename : $filename;

            // Verificar si el disco existe
            if (!in_array($disk, array_keys(config('filesystems.disks')))) {
                throw new \Exception('El disco especificado no existe.');
            }

            // Verificar que podemos escribir en el disco (simplificado)
            try {
                $testPath = $folder ? $folder . '/test_write.tmp' : 'test_write.tmp';
                Storage::disk($disk)->put($testPath, 'test');
                Storage::disk($disk)->delete($testPath);
            } catch (\Exception $e) {
                throw new \Exception('No hay permisos de escritura en el disco.');
            }

            // Eliminar archivo existente si existe
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }

            $result = $file->storeAs($folder, $filename, $disk);
            
            if (!$result || !Storage::disk($disk)->exists($path)) {
                throw new \Exception('Error al guardar el archivo.');
            }

            return $result;

        } catch (\Exception $e) {
            \Log::error('Error en FileUpload::storeWithOriginalName: ' . $e->getMessage());
            return null;
        }
    }
} 