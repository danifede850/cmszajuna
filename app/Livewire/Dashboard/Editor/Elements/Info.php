<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;

class Info extends Component
{
    use WithFileUploads;
    
    public $content;
    public $image;
    public $title;
    public $description;
    public $additionalText;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    // Nuevas propiedades para múltiples imágenes
    public $selectedImages = [];
    public $additionalImages = [];
    
    // Nuevas propiedades para elementos imagen-texto individuales
    public $newElementText = '';
    public $newElementImage;
    public $editingElementIndex = null;
    public $editElementText = '';
    public $editElementImage;
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            // If no items exist, convert current content to first item
            if (isset($this->content['title']) || isset($this->content['description']) || isset($this->content['imageUrl'])) {
                $this->content['items'] = [
                    [
                        'id' => uniqid(),
                        'title' => $this->content['title'] ?? '¿Qué es English Does Work?',
                        'elements' => [
                            [
                                'id' => uniqid(),
                                'text' => $this->content['description'] ?? 'Es el programa de formación de inglés virtual que ofrece el SENA, una alternativa en línea cuyo, objetivo principal es llegar a todas las regiones del país y fortalecer las habilidades lingüísticas y comunicativas en inglés de los colombianos.',
                        'imageUrl' => $this->content['imageUrl'] ?? '',
                            ]
                        ]
                    ]
                ];
            } else {
                $this->content['items'] = [];
            }
        }
        
        // Migrar elementos existentes al nuevo formato
        if (isset($this->content['items'])) {
            foreach ($this->content['items'] as $index => $item) {
                if (!isset($item['elements'])) {
                    // Convertir formato antiguo al nuevo
                    $elements = [];
                    
                    // Elemento principal
                    if (isset($item['description'])) {
                        $elements[] = [
                            'id' => uniqid(),
                            'text' => $item['description'],
                            'imageUrl' => $item['imageUrl'] ?? '',
                        ];
                    }
                    
                    // Elementos adicionales
                    if (isset($item['additionalImages']) && is_array($item['additionalImages'])) {
                        foreach ($item['additionalImages'] as $imgIndex => $additionalImage) {
                            $elements[] = [
                                'id' => uniqid(),
                                'text' => ($imgIndex === 0 && !empty($item['additionalText'])) ? $item['additionalText'] : 'Información adicional.',
                                'imageUrl' => $additionalImage,
                            ];
                        }
                    } elseif (!empty($item['additionalText'])) {
                        $elements[] = [
                            'id' => uniqid(),
                            'text' => $item['additionalText'],
                            'imageUrl' => '',
                        ];
                    }
                    
                    $this->content['items'][$index]['elements'] = $elements;
                    
                    // Limpiar campos antiguos
                    unset($this->content['items'][$index]['description']);
                    unset($this->content['items'][$index]['additionalText']);
                    unset($this->content['items'][$index]['imageUrl']);
                    unset($this->content['items'][$index]['additionalImages']);
                }
            }
        }
        
        $this->content['icon'] = $this->content['icon'] ?? 'info';
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->refreshFiles();
    }
    
    public function refreshFiles()
    {
        $this->files = [];
        $this->directories = [];
        
        try {
            $contents = Storage::disk($this->disk)->files($this->currentPath);
            $directories = Storage::disk($this->disk)->directories($this->currentPath);
            
            // Procesar archivos (sólo imágenes)
            foreach ($contents as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                try {
                    $extension = pathinfo($path, PATHINFO_EXTENSION);
                    
                    // Solo procesamos imágenes
                    $validExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                    if (!in_array(strtolower($extension), $validExtensions)) {
                        continue;
                    }
                    
                    $fileUrl = '';
                    // Solo generar URL si el disco es público
                    if ($this->disk === 'public') {
                        $fileUrl = request()->getSchemeAndHttpHost() . '/storage/' . $path;
                    }
                    
                    $this->files[] = [
                        'name' => basename($path),
                        'path' => $path,
                        'url' => $fileUrl,
                    ];
                } catch (\Exception $e) {
                    continue;
                }
            }
            
            // Procesar directorios
            foreach ($directories as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                $this->directories[] = [
                    'name' => basename($path),
                    'path' => $path,
                ];
            }
        } catch (\Exception $e) {
            if (!empty($this->currentPath)) {
                $this->currentPath = '';
                $this->refreshFiles();
            }
        }
    }
    
    public function navigateTo($path)
    {
        $this->currentPath = $path;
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
    
    public function selectImageFromManager($url)
    {
        $this->selectedImageFromManager = $url;
        $this->showFileManager = false;
        $this->hasChanges = true;
    }
    
    public function addElement($itemIndex = null)
    {
        $this->validate([
            'newElementText' => 'required|string',
            'newElementImage' => 'nullable|image|max:2048',
        ]);
        
        $imageUrl = '';
        if ($this->newElementImage) {
            $imagePath = FileUpload::storeWithOriginalName($this->newElementImage, 'images', 'public');
            $imageUrl = asset('storage/' . $imagePath);
        } elseif ($this->selectedImageFromManager) {
            $imageUrl = $this->selectedImageFromManager;
        }
        
        // Si no se proporciona itemIndex, usar el que está siendo editado actualmente
        $targetIndex = $itemIndex ?? $this->editingIndex;
        
        if ($targetIndex !== null && isset($this->content['items'][$targetIndex])) {
            $this->content['items'][$targetIndex]['elements'][] = [
                'id' => uniqid(),
                'text' => $this->newElementText,
                'imageUrl' => $imageUrl,
            ];
        }
        
        $this->reset(['newElementText', 'newElementImage', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function editElement($itemIndex, $elementIndex)
    {
        // Limpiar primero para evitar conflictos
        $this->resetElementForm();
        
        $this->editingIndex = $itemIndex;
        $this->editingElementIndex = $elementIndex;
        $element = $this->content['items'][$itemIndex]['elements'][$elementIndex];
        $this->editElementText = $element['text'];
        $this->selectedImageFromManager = $element['imageUrl'] ?? '';
    }
    
    public function updateElement()
    {
        if ($this->editingIndex === null || $this->editingElementIndex === null) return;
        
        $this->validate([
            'editElementText' => 'required|string',
            'editElementImage' => 'nullable|image|max:2048',
        ]);
        
        $element = &$this->content['items'][$this->editingIndex]['elements'][$this->editingElementIndex];
        
        if ($this->editElementImage) {
            $imagePath = FileUpload::storeWithOriginalName($this->editElementImage, 'images', 'public');
            $element['imageUrl'] = asset('storage/' . $imagePath);
        } elseif ($this->selectedImageFromManager) {
            $element['imageUrl'] = $this->selectedImageFromManager;
        }
        
        $element['text'] = $this->editElementText;
        
        $this->resetElementForm();
        $this->editingIndex = null;
        $this->hasChanges = true;
    }
    
    public function removeElement($itemIndex, $elementIndex)
    {
        array_splice($this->content['items'][$itemIndex]['elements'], $elementIndex, 1);
        $this->hasChanges = true;
    }
    
    public function moveElementUp($itemIndex, $elementIndex)
    {
        if ($elementIndex <= 0) return;
        
        $temp = $this->content['items'][$itemIndex]['elements'][$elementIndex];
        $this->content['items'][$itemIndex]['elements'][$elementIndex] = $this->content['items'][$itemIndex]['elements'][$elementIndex - 1];
        $this->content['items'][$itemIndex]['elements'][$elementIndex - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveElementDown($itemIndex, $elementIndex)
    {
        $elements = $this->content['items'][$itemIndex]['elements'];
        if ($elementIndex >= count($elements) - 1) return;
        
        $temp = $elements[$elementIndex];
        $this->content['items'][$itemIndex]['elements'][$elementIndex] = $elements[$elementIndex + 1];
        $this->content['items'][$itemIndex]['elements'][$elementIndex + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function addItem()
    {
        $this->validate([
            'title' => 'required|string',
        ]);
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'title' => $this->title,
            'elements' => []
        ];
        
        $this->reset(['title']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        // Limpiar formularios de elementos para evitar conflictos
        $this->resetElementForm();
        
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->title = $item['title'];
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'title' => 'required|string',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        $item['title'] = $this->title;
        
        $this->reset(['title', 'editingIndex']);
        $this->hasChanges = true;
    }
    
    public function removeItem($index)
    {
        array_splice($this->content['items'], $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveItemUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index - 1];
        $this->content['items'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveItemDown($index)
    {
        if ($index >= count($this->content['items']) - 1) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index + 1];
        $this->content['items'][$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function updateColspan()
    {
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > 12) $this->colspan = 12;
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan
        ]);
        
        $this->hasChanges = false;
    }
    
    public function resetElementForm()
    {
        $this->reset(['newElementText', 'newElementImage', 'selectedImageFromManager', 'editElementText', 'editElementImage', 'editingElementIndex']);
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.info');
    }
} 