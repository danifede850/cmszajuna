<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MultipleImageUploader extends Component
{
    use WithFileUploads;

    public $images = [];
    public $uploadPath = '';
    public $disk = 'public';
    public $uploadProgress = [];
    public $isUploading = false;
    public $maxFiles = 20;
    public $maxFileSize = 10240; // 10MB en KB
    public $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    protected $rules = [
        'images.*' => 'required|image|max:10240', // 10MB máximo por imagen
    ];
    
    protected $messages = [
        'images.*.required' => 'Cada archivo debe ser una imagen válida.',
        'images.*.image' => 'Solo se permiten archivos de imagen.',
        'images.*.max' => 'Cada imagen no debe superar los 10MB.',
    ];

    public function mount($path = '', $disk = 'public', $maxFiles = 20)
    {
        $this->uploadPath = $path;
        $this->disk = $disk;
        $this->maxFiles = $maxFiles;
    }

    public function updatedImages()
    {
        // Validar número de archivos
        if (count($this->images) > $this->maxFiles) {
            $this->addError('images', "Solo puedes subir un máximo de {$this->maxFiles} imágenes a la vez.");
            $this->reset('images');
            return;
        }

        // Validar cada archivo
        foreach ($this->images as $index => $image) {
            if (!$image) continue;
            
            $extension = strtolower($image->getClientOriginalExtension());
            
            if (!in_array($extension, $this->allowedExtensions)) {
                $this->addError("images.{$index}", "El archivo {$image->getClientOriginalName()} no es una imagen válida. Solo se permiten: " . implode(', ', $this->allowedExtensions));
                continue;
            }
            
            if ($image->getSize() > ($this->maxFileSize * 1024)) {
                $this->addError("images.{$index}", "La imagen {$image->getClientOriginalName()} supera el tamaño máximo de {$this->maxFileSize}KB.");
                continue;
            }
        }
    }

    public function uploadImages()
    {
        try {
            $this->isUploading = true;
            $this->uploadProgress = [];
            
            if (empty($this->images)) {
                $this->addError('images', 'Debes seleccionar al menos una imagen para subir.');
                $this->isUploading = false;
                return;
            }

            $this->validate();
            
            $uploadedCount = 0;
            $errorCount = 0;
            $errorMessages = [];
            $uploadedImages = [];
            
            foreach ($this->images as $index => $image) {
                try {
                    if (!$image) continue;
                    
                    $filename = $image->getClientOriginalName();
                    $extension = $image->getClientOriginalExtension();
                    $path = $this->uploadPath ? $this->uploadPath . '/' . $filename : $filename;
                    
                    // Si ya existe un archivo con el mismo nombre, añadimos un timestamp
                    if (Storage::disk($this->disk)->exists($path)) {
                        $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
                        $filename = $nameWithoutExt . '_' . time() . '_' . $index . '.' . $extension;
                        $path = $this->uploadPath ? $this->uploadPath . '/' . $filename : $filename;
                    }
                    
                    // Guardar la imagen
                    $savedPath = $image->storeAs($this->uploadPath, $filename, $this->disk);
                    
                    // Verificar que se guardó correctamente
                    if (!Storage::disk($this->disk)->exists($savedPath)) {
                        throw new \Exception('La imagen no se pudo guardar correctamente');
                    }
                    
                    $uploadedImages[] = [
                        'name' => $filename,
                        'path' => $savedPath,
                        'url' => Storage::disk($this->disk)->url($savedPath),
                        'size' => $image->getSize()
                    ];
                    
                    $uploadedCount++;
                    $this->uploadProgress[$index] = 100;
                    
                } catch (\Exception $e) {
                    $errorMessages[] = "Error al subir {$filename}: " . $e->getMessage();
                    $errorCount++;
                }
            }
            
            // Limpiar archivos después de subir
            $this->reset(['images', 'uploadProgress']);
            $this->isUploading = false;
            
            // Emitir eventos
            if ($uploadedCount > 0) {
                $this->dispatch('images-uploaded', [
                    'message' => "Se subieron correctamente {$uploadedCount} imagen(es).",
                    'count' => $uploadedCount,
                    'images' => $uploadedImages
                ]);
            }
            
            if (!empty($errorMessages)) {
                foreach ($errorMessages as $errorMessage) {
                    $this->addError('images', $errorMessage);
                }
            }
            
            // Notificación de resultado
            if ($errorCount === 0) {
                session()->flash('success', "¡Perfecto! Se subieron {$uploadedCount} imágenes correctamente.");
            } else {
                session()->flash('warning', "Se subieron {$uploadedCount} imágenes. {$errorCount} tuvieron errores.");
            }
            
        } catch (\Exception $e) {
            $this->isUploading = false;
            $this->addError('images', 'Error general al subir imágenes: ' . $e->getMessage());
        }
    }

    public function removeImage($index)
    {
        unset($this->images[$index]);
        $this->images = array_values($this->images); // Reindexar array
    }

    public function clearAll()
    {
        $this->reset(['images', 'uploadProgress']);
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.multiple-image-uploader');
    }
} 