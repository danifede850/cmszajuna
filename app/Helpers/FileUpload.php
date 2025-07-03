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
    public static function storeWithOriginalName(UploadedFile $file, string $folder = '', string $disk = 'public'): string
    {
        $filename = $file->getClientOriginalName();
        $path = $folder ? $folder . '/' . $filename : $filename;

        if (Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }

        return $file->storeAs($folder, $filename, $disk);
    }
} 