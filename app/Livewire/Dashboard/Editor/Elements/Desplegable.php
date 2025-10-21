<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Traits\LogsPageActivity;

class Desplegable extends Component
{
    use WithFileUploads, LogsPageActivity;
    public $content;
    public $parentId;
    public $pageId;
    
    // Propiedades para edición
    public $title;
    public $pdfUrl;
    public $videoUrl;
    public $showOfferButton;
    public $offerUrl;
    public $offerText;
    public $colspan;
    public $tipoFormacion;
    public $especializacionPersonalizada;
    public $sniesCode;
    
    // Nuevos campos para especializaciones personalizadas
    public $duracionPrograma;
    public $modalidad;
    public $nivelAcademico;
    public $codigoPrograma;
    public $requisitosIngreso;
    public $objetivosPrograma;
    public $urlInformacionAdicional;
    public $visible = true;
    public $editingIndex = null;
    public $hasChanges = false;
    
    // Propiedades para personalización del hover
    public $hoverBackgroundColor = '#39a900';
    public $hoverTextColor = '#ffffff';
    public $hoverBorderColor = '#39a900';
    
    // Propiedades para personalización de especialización personalizada
    public $especializacionBorderColor = '#3b82f6';
    public $especializacionBackgroundColor = '#eff6ff';
    public $especializacionTextColor = '#1e40af';
    public $especializacionIconColor = '#2563eb';
    
    // Títulos personalizables para campos de información adicional
    public $tituloDuracion = 'Duración';
    public $tituloModalidad = 'Modalidad';
    public $tituloNivel = 'Nivel';
    public $tituloCodigo = 'Código';
    public $tituloRequisitos = 'Requisitos de ingreso';
    public $tituloObjetivos = 'Objetivos del programa';
    public $tituloMasInformacion = 'Más información';
    
    // Iconos personalizados para cada elemento
    public $pdfIcon = '';
    public $videoIcon = '';
    public $offerIcon = '';
    
    // Propiedades para iconos Zajuna específicos de elementos
    public $showIconSelector = null; // 'pdf', 'video', 'offer' o null
    
    // Propiedades para el gestor de archivos
    public $showFileManager = false;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    public $currentIconType = null; // 'pdf', 'video', 'offer'
    
    // Imágenes específicas del gestor
    public $pdfImage = '';
    public $videoImage = '';
    public $offerImage = '';
    
    // Propiedades para subir archivos
    public $uploadingPdfIcon = null;
    public $uploadingVideoIcon = null;
    public $uploadingOfferIcon = null;
    
    // Lista de iconos Zajuna disponibles (actualizada para coincidir con el CSS)
    public $availableZajunaIcons = [
        'zicon-247', 'zicon-a', 'zicon-a-', 'zicon-add', 'zicon-administration-server',
        'zicon-alert', 'zicon-api', 'zicon-assitent', 'zicon-calendar-check', 'zicon-calendar',
        'zicon-camp', 'zicon-campesena', 'zicon-cancel', 'zicon-certificated', 'zicon-change-image',
        'zicon-change', 'zicon-clock', 'zicon-closed-eyes', 'zicon-color', 'zicon-computer',
        'zicon-conference', 'zicon-contrast', 'zicon-conversation-1', 'zicon-conversation', 'zicon-cv',
        'zicon-dashboard', 'zicon-data-analyze', 'zicon-dislexia', 'zicon-document', 'zicon-down',
        'zicon-download-1', 'zicon-download', 'zicon-edit-text', 'zicon-edit', 'zicon-educate',
        'zicon-email', 'zicon-employment-sector', 'zicon-evidence-a', 'zicon-evidence', 'zicon-excelent',
        'zicon-facebook', 'zicon-facetime', 'zicon-farmer', 'zicon-feedback', 'zicon-feel',
        'zicon-feel1', 'zicon-field', 'zicon-folder', 'zicon-graduate', 'zicon-hans',
        'zicon-help-world', 'zicon-help', 'zicon-home', 'zicon-id', 'zicon-instagram',
        'zicon-instruction', 'zicon-instructors', 'zicon-integration', 'zicon-investigation-1', 'zicon-investigation',
        'zicon-key', 'zicon-lawer', 'zicon-left', 'zicon-level', 'zicon-library',
        'zicon-listen', 'zicon-loading', 'zicon-location', 'zicon-locker', 'zicon-logo-zajuna',
        'zicon-logout-a', 'zicon-logout', 'zicon-math', 'zicon-meet', 'zicon-menu',
        'zicon-message', 'zicon-metadata', 'zicon-name', 'zicon-navegation', 'zicon-notebook',
        'zicon-notification-c', 'zicon-notification', 'zicon-numbers', 'zicon-open-eye', 'zicon-open-eye-2',
        'zicon-paper', 'zicon-pdf-download', 'zicon-person', 'zicon-point-refer', 'zicon-pqr',
        'zicon-preview-picture', 'zicon-process', 'zicon-profile', 'zicon-prosecution', 'zicon-red',
        'zicon-relation', 'zicon-relation-1', 'zicon-relation-2', 'zicon-resotore', 'zicon-review',
        'zicon-review-time', 'zicon-right', 'zicon-search', 'zicon-security', 'zicon-seeds',
        'zicon-send-mensagge', 'zicon-server-1', 'zicon-server', 'zicon-settings-2', 'zicon-settings-doc',
        'zicon-settings-folder', 'zicon-settings-red', 'zicon-settings-world', 'zicon-settings-1', 'zicon-settings',
        'zicon-social-media', 'zicon-sofia-plus', 'zicon-star', 'zicon-support-1', 'zicon-support',
        'zicon-team', 'zicon-teamwork', 'zicon-test', 'zicon-time-line', 'zicon-time',
        'zicon-touch', 'zicon-training', 'zicon-up', 'zicon-upgrade', 'zicon-upload',
        'zicon-user-review', 'zicon-user-sena', 'zicon-verficated', 'zicon-verificate', 'zicon-verified',
        'zicon-video', 'zicon-voice', 'zicon-voice-assistant', 'zicon-win', 'zicon-x', 'zicon-youtube'
    ];
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            // Si no existen items, convertir el contenido actual al primer item
            if (isset($this->content['title'])) {
                $this->content['items'] = [
                    [
                        'id' => uniqid(),
                        'title' => $this->content['title'] ?? 'Título del desplegable',
                        'pdfUrl' => $this->content['pdfUrl'] ?? '',
                        'videoUrl' => $this->content['videoUrl'] ?? '',
                        'showOfferButton' => $this->content['showOfferButton'] ?? false,
                        'offerUrl' => $this->content['offerUrl'] ?? '#',
                        'offerText' => $this->content['offerText'] ?? 'Ver oferta',
                        'tipoFormacion' => $this->content['tipoFormacion'] ?? '',
                        'sniesCode' => $this->content['sniesCode'] ?? '',
                        'visible' => true,
                    ]
                ];
            } else {
                $this->content['items'] = [];
            }
        }
        
        // Asegurar que todos los elementos existentes tengan la propiedad visible
        foreach ($this->content['items'] as $index => $item) {
            if (!isset($item['visible'])) {
                $this->content['items'][$index]['visible'] = true;
            }
        }
        
        $this->content['icon'] = $this->content['icon'] ?? 'chevron-down';
        $this->colspan = $this->content['colspan'] ?? 1;
        
        // Asegurar que el contenido tenga el colspan correcto
        $this->content['colspan'] = $this->colspan;
        
        // Inicializar propiedades de hover si no existen
        $this->hoverBackgroundColor = $this->content['hoverBackgroundColor'] ?? '#39a900';
        $this->hoverTextColor = $this->content['hoverTextColor'] ?? '#ffffff';
        $this->hoverBorderColor = $this->content['hoverBorderColor'] ?? '#39a900';
        
        // Inicializar propiedades de especialización personalizada
        $this->especializacionBorderColor = $this->content['especializacionBorderColor'] ?? '#3b82f6';
        $this->especializacionBackgroundColor = $this->content['especializacionBackgroundColor'] ?? '#eff6ff';
        $this->especializacionTextColor = $this->content['especializacionTextColor'] ?? '#1e40af';
        $this->especializacionIconColor = $this->content['especializacionIconColor'] ?? '#2563eb';
        
        // Inicializar títulos personalizables
        $this->tituloDuracion = $this->content['tituloDuracion'] ?? 'Duración';
        $this->tituloModalidad = $this->content['tituloModalidad'] ?? 'Modalidad';
        $this->tituloNivel = $this->content['tituloNivel'] ?? 'Nivel';
        $this->tituloCodigo = $this->content['tituloCodigo'] ?? 'Código';
        $this->tituloRequisitos = $this->content['tituloRequisitos'] ?? 'Requisitos de ingreso';
        $this->tituloObjetivos = $this->content['tituloObjetivos'] ?? 'Objetivos del programa';
        $this->tituloMasInformacion = $this->content['tituloMasInformacion'] ?? 'Más información';
    }
    
    public function addItem()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'pdfUrl' => 'required|string|url',
            'videoUrl' => 'required|string|url',
            'offerUrl' => 'nullable|string',
            'offerText' => 'nullable|string|max:255',
            'tipoFormacion' => 'required|string|in:tecnólogo,técnico',
            'especializacionPersonalizada' => 'nullable|string|max:100',
            'sniesCode' => 'nullable|string|max:20',
            'duracionPrograma' => 'nullable|string|max:100',
            'modalidad' => 'nullable|string|in:presencial,virtual,mixta,distancia',
            'nivelAcademico' => 'nullable|string|in:pregrado,posgrado,especializacion,maestria,doctorado,diplomado,certificacion',
            'codigoPrograma' => 'nullable|string|max:50',
            'requisitosIngreso' => 'nullable|string|max:1000',
            'objetivosPrograma' => 'nullable|string|max:1000',
            'urlInformacionAdicional' => 'nullable|string|max:500',
        ], [
            'title.required' => 'El título es obligatorio.',
            'pdfUrl.required' => 'La URL del PDF es obligatoria.',
            'pdfUrl.url' => 'La URL del PDF debe ser una URL válida.',
            'videoUrl.required' => 'La URL del video es obligatoria.',
            'videoUrl.url' => 'La URL del video debe ser una URL válida.',
            'tipoFormacion.required' => 'El tipo de formación es obligatorio.',
            'tipoFormacion.in' => 'El tipo de formación debe ser: tecnólogo o técnico.',
        ]);
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'title' => $this->title,
            'pdfUrl' => $this->pdfUrl,
            'videoUrl' => $this->videoUrl,
            'showOfferButton' => $this->showOfferButton,
            'offerUrl' => $this->offerUrl,
            'offerText' => $this->offerText,
            'tipoFormacion' => $this->tipoFormacion,
            'especializacionPersonalizada' => $this->especializacionPersonalizada,
            'sniesCode' => $this->sniesCode,
            'duracionPrograma' => $this->duracionPrograma,
            'modalidad' => $this->modalidad,
            'nivelAcademico' => $this->nivelAcademico,
            'codigoPrograma' => $this->codigoPrograma,
            'requisitosIngreso' => $this->requisitosIngreso,
            'objetivosPrograma' => $this->objetivosPrograma,
            'urlInformacionAdicional' => $this->urlInformacionAdicional,
            'visible' => $this->visible,
            'pdfIcon' => $this->pdfIcon,
            'videoIcon' => $this->videoIcon,
            'offerIcon' => $this->offerIcon,
            'pdfImage' => $this->pdfImage,
            'videoImage' => $this->videoImage,
            'offerImage' => $this->offerImage,
            // Propiedades de personalización por item
            'especializacionBorderColor' => $this->especializacionBorderColor,
            'especializacionBackgroundColor' => $this->especializacionBackgroundColor,
            'especializacionTextColor' => $this->especializacionTextColor,
            'especializacionIconColor' => $this->especializacionIconColor,
            'tituloDuracion' => $this->tituloDuracion,
            'tituloModalidad' => $this->tituloModalidad,
            'tituloNivel' => $this->tituloNivel,
            'tituloCodigo' => $this->tituloCodigo,
            'tituloRequisitos' => $this->tituloRequisitos,
            'tituloObjetivos' => $this->tituloObjetivos,
            'tituloMasInformacion' => $this->tituloMasInformacion,
        ];
        
        // Registrar actividad granular
        if ($this->pageId) {
            $this->logElementActivity(
                $this->pageId,
                'element_added',
                'desplegable',
                [
                    'title' => $this->title,
                    'tipoFormacion' => $this->tipoFormacion,
                    'modalidad' => $this->modalidad
                ],
                'Desplegable'
            );
        }
        
        $this->reset(['title', 'pdfUrl', 'videoUrl', 'showOfferButton', 'offerUrl', 'offerText', 'tipoFormacion', 'especializacionPersonalizada', 'sniesCode', 'duracionPrograma', 'modalidad', 'nivelAcademico', 'codigoPrograma', 'requisitosIngreso', 'objetivosPrograma', 'urlInformacionAdicional', 'visible', 'pdfIcon', 'videoIcon', 'offerIcon', 'pdfImage', 'videoImage', 'offerImage', 'uploadingPdfIcon', 'uploadingVideoIcon', 'uploadingOfferIcon']);
        $this->hasChanges = true;
        
        // Guardar cambios inmediatamente
        $this->saveChanges();
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->title = $item['title'];
        $this->pdfUrl = $item['pdfUrl'] ?? '';
        $this->videoUrl = $item['videoUrl'] ?? '';
        $this->showOfferButton = $item['showOfferButton'] ?? false;
        $this->offerUrl = $item['offerUrl'] ?? '#';
        $this->offerText = $item['offerText'] ?? 'Ver oferta';
        $this->tipoFormacion = $item['tipoFormacion'] ?? '';
        $this->especializacionPersonalizada = $item['especializacionPersonalizada'] ?? '';
        $this->sniesCode = $item['sniesCode'] ?? '';
        $this->duracionPrograma = $item['duracionPrograma'] ?? '';
        $this->modalidad = $item['modalidad'] ?? '';
        $this->nivelAcademico = $item['nivelAcademico'] ?? '';
        $this->codigoPrograma = $item['codigoPrograma'] ?? '';
        $this->requisitosIngreso = $item['requisitosIngreso'] ?? '';
        $this->objetivosPrograma = $item['objetivosPrograma'] ?? '';
        $this->urlInformacionAdicional = $item['urlInformacionAdicional'] ?? '';
        $this->visible = $item['visible'] ?? true;
        $this->pdfIcon = $item['pdfIcon'] ?? '';
        $this->videoIcon = $item['videoIcon'] ?? '';
        $this->offerIcon = $item['offerIcon'] ?? '';
        $this->pdfImage = $item['pdfImage'] ?? '';
        $this->videoImage = $item['videoImage'] ?? '';
        $this->offerImage = $item['offerImage'] ?? '';
        
        // Cargar propiedades de personalización del item
        $this->especializacionBorderColor = $item['especializacionBorderColor'] ?? '#3b82f6';
        $this->especializacionBackgroundColor = $item['especializacionBackgroundColor'] ?? '#eff6ff';
        $this->especializacionTextColor = $item['especializacionTextColor'] ?? '#1e40af';
        $this->especializacionIconColor = $item['especializacionIconColor'] ?? '#2563eb';
        $this->tituloDuracion = $item['tituloDuracion'] ?? 'Duración';
        $this->tituloModalidad = $item['tituloModalidad'] ?? 'Modalidad';
        $this->tituloNivel = $item['tituloNivel'] ?? 'Nivel';
        $this->tituloCodigo = $item['tituloCodigo'] ?? 'Código';
        $this->tituloRequisitos = $item['tituloRequisitos'] ?? 'Requisitos de ingreso';
        $this->tituloObjetivos = $item['tituloObjetivos'] ?? 'Objetivos del programa';
        $this->tituloMasInformacion = $item['tituloMasInformacion'] ?? 'Más información';
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'title' => 'required|string|max:255',
            'pdfUrl' => 'nullable|string',
            'videoUrl' => 'nullable|string',
            'offerUrl' => 'nullable|string',
            'offerText' => 'nullable|string|max:255',
            'tipoFormacion' => 'nullable|string|in:tecnólogo,técnico',
            'especializacionPersonalizada' => 'nullable|string|max:100',
            'sniesCode' => 'nullable|string|max:20',
            'duracionPrograma' => 'nullable|string|max:100',
            'modalidad' => 'nullable|string|in:presencial,virtual,mixta,distancia',
            'nivelAcademico' => 'nullable|string|in:pregrado,posgrado,especializacion,maestria,doctorado,diplomado,certificacion',
            'codigoPrograma' => 'nullable|string|max:50',
            'requisitosIngreso' => 'nullable|string|max:1000',
            'objetivosPrograma' => 'nullable|string|max:1000',
            'urlInformacionAdicional' => 'nullable|string|max:500',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        $item['title'] = $this->title;
        $item['pdfUrl'] = $this->pdfUrl;
        $item['videoUrl'] = $this->videoUrl;
        $item['showOfferButton'] = $this->showOfferButton;
        $item['offerUrl'] = $this->offerUrl;
        $item['offerText'] = $this->offerText;
        $item['tipoFormacion'] = $this->tipoFormacion;
        $item['especializacionPersonalizada'] = $this->especializacionPersonalizada;
        $item['sniesCode'] = $this->sniesCode;
        $item['duracionPrograma'] = $this->duracionPrograma;
        $item['modalidad'] = $this->modalidad;
        $item['nivelAcademico'] = $this->nivelAcademico;
        $item['codigoPrograma'] = $this->codigoPrograma;
        $item['requisitosIngreso'] = $this->requisitosIngreso;
        $item['objetivosPrograma'] = $this->objetivosPrograma;
        $item['urlInformacionAdicional'] = $this->urlInformacionAdicional;
        $item['visible'] = $this->visible;
        $item['pdfIcon'] = $this->pdfIcon;
        $item['videoIcon'] = $this->videoIcon;
        $item['offerIcon'] = $this->offerIcon;
        $item['pdfImage'] = $this->pdfImage;
        $item['videoImage'] = $this->videoImage;
        $item['offerImage'] = $this->offerImage;
        
        // Guardar propiedades de personalización del item
        $item['especializacionBorderColor'] = $this->especializacionBorderColor;
        $item['especializacionBackgroundColor'] = $this->especializacionBackgroundColor;
        $item['especializacionTextColor'] = $this->especializacionTextColor;
        $item['especializacionIconColor'] = $this->especializacionIconColor;
        $item['tituloDuracion'] = $this->tituloDuracion;
        $item['tituloModalidad'] = $this->tituloModalidad;
        $item['tituloNivel'] = $this->tituloNivel;
        $item['tituloCodigo'] = $this->tituloCodigo;
        $item['tituloRequisitos'] = $this->tituloRequisitos;
        $item['tituloObjetivos'] = $this->tituloObjetivos;
        $item['tituloMasInformacion'] = $this->tituloMasInformacion;
        
        $this->reset(['title', 'pdfUrl', 'videoUrl', 'showOfferButton', 'offerUrl', 'offerText', 'tipoFormacion', 'especializacionPersonalizada', 'sniesCode', 'duracionPrograma', 'modalidad', 'nivelAcademico', 'codigoPrograma', 'requisitosIngreso', 'objetivosPrograma', 'urlInformacionAdicional', 'visible', 'pdfIcon', 'videoIcon', 'offerIcon', 'pdfImage', 'videoImage', 'offerImage', 'uploadingPdfIcon', 'uploadingVideoIcon', 'uploadingOfferIcon', 'editingIndex']);
        $this->hasChanges = true;
        
        // Guardar cambios inmediatamente
        $this->saveChanges();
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
    
    public function toggleItemVisibility($index)
    {
        if (!isset($this->content['items'][$index])) return;
        
        $this->content['items'][$index]['visible'] = !($this->content['items'][$index]['visible'] ?? true);
        $this->hasChanges = true;
    }
    
    public function updateColspan()
    {
        // Validar que el colspan no exceda las columnas de la sección padre
        $maxColspan = $this->getMaxColspanFromParent();
        
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > $maxColspan) {
            $this->colspan = $maxColspan;
            session()->flash('colspan-warning', "El ancho se ha limitado a {$maxColspan} columnas para evitar desbordamiento en la sección.");
        }
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function getMaxColspanFromParent()
    {
        // Retornar 12 como máximo
        // La validación real se hace en el frontend con Alpine.js
        // que lee las columnas reales del padre desde localStorage
        return 12;
    }
    
    public function getValidColspan()
    {
        $maxColspan = $this->getMaxColspanFromParent();
        return min($this->colspan ?? 1, $maxColspan);
    }
    
    private function findParentSection($content, $parentId)
    {
        foreach ($content as $item) {
            if ($item['id'] == $parentId && $item['type'] === 'section') {
                return $item;
            }
            
            // Buscar recursivamente en elementos anidados
            if (isset($item['data']) && is_array($item['data'])) {
                $found = $this->findParentSection($item['data'], $parentId);
                if ($found) {
                    return $found;
                }
            }
        }
        
        return null;
    }
    

    
    // Métodos para iconos específicos de elementos
    public function selectPdfIcon($iconClass)
    {
        $this->pdfIcon = $iconClass;
        $this->pdfImage = ''; // Limpiar imagen del gestor
        $this->hasChanges = true;
    }
    
    public function selectVideoIcon($iconClass)
    {
        $this->videoIcon = $iconClass;
        $this->videoImage = ''; // Limpiar imagen del gestor
        $this->hasChanges = true;
    }
    
    public function selectOfferIcon($iconClass)
    {
        $this->offerIcon = $iconClass;
        $this->offerImage = ''; // Limpiar imagen del gestor
        $this->hasChanges = true;
    }
    
    public function clearPdfIcon()
    {
        $this->pdfIcon = '';
        $this->pdfImage = '';
        $this->hasChanges = true;
    }
    
    public function clearVideoIcon()
    {
        $this->videoIcon = '';
        $this->videoImage = '';
        $this->hasChanges = true;
    }
    
    public function clearOfferIcon()
    {
        $this->offerIcon = '';
        $this->offerImage = '';
        $this->hasChanges = true;
    }
    
    // Métodos para el gestor de archivos
    public function openFileManager($iconType)
    {
        $this->currentIconType = $iconType;
        $this->showFileManager = true;
        $this->loadFiles();
    }
    
    public function loadFiles()
    {
        try {
            $path = $this->currentPath;
            $contents = Storage::disk($this->disk)->listContents($path, false);
            
            $this->directories = [];
            $this->files = [];
            
            foreach ($contents as $item) {
                if ($item['type'] === 'dir') {
                    $this->directories[] = [
                        'name' => basename($item['path']),
                        'path' => $item['path']
                    ];
                } elseif ($item['type'] === 'file' && $this->isImageFile($item['path'])) {
                    $this->files[] = [
                        'name' => basename($item['path']),
                        'path' => $item['path'],
                        'url' => Storage::disk($this->disk)->url($item['path'])
                    ];
                }
            }
            
            // Ordenar directorios y archivos alfabéticamente
            usort($this->directories, fn($a, $b) => strcasecmp($a['name'], $b['name']));
            usort($this->files, fn($a, $b) => strcasecmp($a['name'], $b['name']));
            
        } catch (\Exception $e) {
            $this->directories = [];
            $this->files = [];
        }
    }
    
    private function isImageFile($path)
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']);
    }
    
    public function navigateTo($directory)
    {
        $this->currentPath = $directory;
        $this->loadFiles();
    }
    
    public function navigateUp()
    {
        if (empty($this->currentPath)) {
            return;
        }
        
        $parentPath = dirname($this->currentPath);
        if ($parentPath === '.') {
            $parentPath = '';
        }
        $this->currentPath = $parentPath;
        $this->loadFiles();
    }
    
    public function selectImageFromManager($imageUrl)
    {
        if ($this->currentIconType === 'pdf') {
            $this->pdfIcon = ''; // Limpiar icono Zajuna
            $this->pdfImage = $imageUrl;
        } elseif ($this->currentIconType === 'video') {
            $this->videoIcon = ''; // Limpiar icono Zajuna
            $this->videoImage = $imageUrl;
        } elseif ($this->currentIconType === 'offer') {
            $this->offerIcon = ''; // Limpiar icono Zajuna
            $this->offerImage = $imageUrl;
        }
        
        $this->showFileManager = false;
        $this->hasChanges = true;
    }
    
    // Métodos para subir archivos
    public function uploadPdfIcon()
    {
        $this->validate([
            'uploadingPdfIcon' => 'required|image|max:2048', // 2MB máximo
        ]);
        
        $path = $this->uploadingPdfIcon->store('icons', 'public');
        $url = Storage::disk('public')->url($path);
        
        // Limpiar otros iconos y establecer la nueva imagen
        $this->pdfIcon = '';
        $this->pdfImage = $url;
        $this->uploadingPdfIcon = null;
        $this->hasChanges = true;
    }
    
    public function uploadVideoIcon()
    {
        $this->validate([
            'uploadingVideoIcon' => 'required|image|max:2048', // 2MB máximo
        ]);
        
        $path = $this->uploadingVideoIcon->store('icons', 'public');
        $url = Storage::disk('public')->url($path);
        
        // Limpiar otros iconos y establecer la nueva imagen
        $this->videoIcon = '';
        $this->videoImage = $url;
        $this->uploadingVideoIcon = null;
        $this->hasChanges = true;
    }
    
    public function uploadOfferIcon()
    {
        $this->validate([
            'uploadingOfferIcon' => 'required|image|max:2048', // 2MB máximo
        ]);
        
        $path = $this->uploadingOfferIcon->store('icons', 'public');
        $url = Storage::disk('public')->url($path);
        
        // Limpiar otros iconos y establecer la nueva imagen
        $this->offerIcon = '';
        $this->offerImage = $url;
        $this->uploadingOfferIcon = null;
        $this->hasChanges = true;
    }
    
    // Métodos para personalización del hover
    public function updateHoverSettings()
    {
        $this->validate([
            'hoverBackgroundColor' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'hoverTextColor' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'hoverBorderColor' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);
        
        $this->content['hoverBackgroundColor'] = $this->hoverBackgroundColor;
        $this->content['hoverTextColor'] = $this->hoverTextColor;
        $this->content['hoverBorderColor'] = $this->hoverBorderColor;
        
        $this->hasChanges = true;
    }
    
    public function resetHoverSettings()
    {
        $this->hoverBackgroundColor = '#39a900';
        $this->hoverTextColor = '#ffffff';
        $this->hoverBorderColor = '#39a900';
        
        $this->content['hoverBackgroundColor'] = $this->hoverBackgroundColor;
        $this->content['hoverTextColor'] = $this->hoverTextColor;
        $this->content['hoverBorderColor'] = $this->hoverBorderColor;
        
        $this->hasChanges = true;
    }
    
    // Métodos para personalización de especialización personalizada
    public function updateEspecializacionSettings()
    {
        $this->validate([
            'especializacionBorderColor' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'especializacionBackgroundColor' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'especializacionTextColor' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'especializacionIconColor' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'tituloDuracion' => 'nullable|string|max:50',
            'tituloModalidad' => 'nullable|string|max:50',
            'tituloNivel' => 'nullable|string|max:50',
            'tituloCodigo' => 'nullable|string|max:50',
            'tituloRequisitos' => 'nullable|string|max:100',
            'tituloObjetivos' => 'nullable|string|max:100',
            'tituloMasInformacion' => 'nullable|string|max:50',
        ]);
        
        $this->content['especializacionBorderColor'] = $this->especializacionBorderColor;
        $this->content['especializacionBackgroundColor'] = $this->especializacionBackgroundColor;
        $this->content['especializacionTextColor'] = $this->especializacionTextColor;
        $this->content['especializacionIconColor'] = $this->especializacionIconColor;
        $this->content['tituloDuracion'] = $this->tituloDuracion;
        $this->content['tituloModalidad'] = $this->tituloModalidad;
        $this->content['tituloNivel'] = $this->tituloNivel;
        $this->content['tituloCodigo'] = $this->tituloCodigo;
        $this->content['tituloRequisitos'] = $this->tituloRequisitos;
        $this->content['tituloObjetivos'] = $this->tituloObjetivos;
        $this->content['tituloMasInformacion'] = $this->tituloMasInformacion;
        
        $this->hasChanges = true;
    }
    
    public function resetEspecializacionSettings()
    {
        $this->especializacionBorderColor = '#3b82f6';
        $this->especializacionBackgroundColor = '#eff6ff';
        $this->especializacionTextColor = '#1e40af';
        $this->especializacionIconColor = '#2563eb';
        $this->tituloDuracion = 'Duración';
        $this->tituloModalidad = 'Modalidad';
        $this->tituloNivel = 'Nivel';
        $this->tituloCodigo = 'Código';
        $this->tituloRequisitos = 'Requisitos de ingreso';
        $this->tituloObjetivos = 'Objetivos del programa';
        $this->tituloMasInformacion = 'Más información';
        
        $this->content['especializacionBorderColor'] = $this->especializacionBorderColor;
        $this->content['especializacionBackgroundColor'] = $this->especializacionBackgroundColor;
        $this->content['especializacionTextColor'] = $this->especializacionTextColor;
        $this->content['especializacionIconColor'] = $this->especializacionIconColor;
        $this->content['tituloDuracion'] = $this->tituloDuracion;
        $this->content['tituloModalidad'] = $this->tituloModalidad;
        $this->content['tituloNivel'] = $this->tituloNivel;
        $this->content['tituloCodigo'] = $this->tituloCodigo;
        $this->content['tituloRequisitos'] = $this->tituloRequisitos;
        $this->content['tituloObjetivos'] = $this->tituloObjetivos;
        $this->content['tituloMasInformacion'] = $this->tituloMasInformacion;
        
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan,
            'icon' => $this->content['icon'],
            'type' => $this->content['type'] ?? 'desplegable',
            'hoverBackgroundColor' => $this->hoverBackgroundColor,
            'hoverTextColor' => $this->hoverTextColor,
            'hoverBorderColor' => $this->hoverBorderColor,
            'especializacionBorderColor' => $this->especializacionBorderColor,
            'especializacionBackgroundColor' => $this->especializacionBackgroundColor,
            'especializacionTextColor' => $this->especializacionTextColor,
            'especializacionIconColor' => $this->especializacionIconColor,
            'tituloDuracion' => $this->tituloDuracion,
            'tituloModalidad' => $this->tituloModalidad,
            'tituloNivel' => $this->tituloNivel,
            'tituloCodigo' => $this->tituloCodigo,
            'tituloRequisitos' => $this->tituloRequisitos,
            'tituloObjetivos' => $this->tituloObjetivos,
            'tituloMasInformacion' => $this->tituloMasInformacion,
        ]);
        
        // Registrar actividad granular
        $this->logComponentActivity();
        
        $this->hasChanges = false;
    }
    
    /**
     * Registra la actividad del componente en el historial
     */
    private function logComponentActivity()
    {
        try {
            $pageId = $this->pageId ?? null;
            
            if (!$pageId) {
                $this->js("
                    const savedPageId = localStorage.getItem('editor-selected-page-id');
                    if (savedPageId) {
                        \$wire.set('pageId', savedPageId);
                        \$wire.logComponentActivityWithPageId(savedPageId);
                    }
                ");
                return;
            }
            
            $this->logComponentActivityWithPageId($pageId);
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad del componente: ' . $e->getMessage());
        }
    }
    
    /**
     * Registra la actividad con el pageId específico
     */
    public function logComponentActivityWithPageId($pageId)
    {
        try {
            $page = \App\Models\Page::find($pageId);
            if (!$page) return;
            
            // Generar descripción del componente
            $details = '';
            if (!empty($this->content['title'])) {
                $details = ': "' . $this->content['title'] . '"';
            } elseif (!empty($this->content['items']) && count($this->content['items']) > 0) {
                $itemsCount = count($this->content['items']);
                $details = ' (' . $itemsCount . ' elemento' . ($itemsCount != 1 ? 's' : '') . ')';
            }
            
            $description = "modificó el componente Desplegable{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Desplegable'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Desplegable',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
    }
    
    public function updatedColspan()
    {
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
        
        // Actualizar inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan,
            'icon' => $this->content['icon'],
            'type' => $this->content['type'] ?? 'desplegable',
            'hoverBackgroundColor' => $this->hoverBackgroundColor,
            'hoverTextColor' => $this->hoverTextColor,
            'hoverBorderColor' => $this->hoverBorderColor,
            'especializacionBorderColor' => $this->especializacionBorderColor,
            'especializacionBackgroundColor' => $this->especializacionBackgroundColor,
            'especializacionTextColor' => $this->especializacionTextColor,
            'especializacionIconColor' => $this->especializacionIconColor,
            'tituloDuracion' => $this->tituloDuracion,
            'tituloModalidad' => $this->tituloModalidad,
            'tituloNivel' => $this->tituloNivel,
            'tituloCodigo' => $this->tituloCodigo,
            'tituloRequisitos' => $this->tituloRequisitos,
            'tituloObjetivos' => $this->tituloObjetivos,
            'tituloMasInformacion' => $this->tituloMasInformacion,
        ]);
        
        // Forzar actualización del componente
        $this->dispatch('$refresh');
    }
    
    // Métodos para actualizar propiedades de personalización en tiempo real
    public function updatedEspecializacionBorderColor()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['especializacionBorderColor'] = $this->especializacionBorderColor;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedEspecializacionBackgroundColor()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['especializacionBackgroundColor'] = $this->especializacionBackgroundColor;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedEspecializacionTextColor()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['especializacionTextColor'] = $this->especializacionTextColor;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedEspecializacionIconColor()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['especializacionIconColor'] = $this->especializacionIconColor;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedTituloDuracion()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['tituloDuracion'] = $this->tituloDuracion;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedTituloModalidad()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['tituloModalidad'] = $this->tituloModalidad;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedTituloNivel()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['tituloNivel'] = $this->tituloNivel;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedTituloCodigo()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['tituloCodigo'] = $this->tituloCodigo;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedTituloRequisitos()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['tituloRequisitos'] = $this->tituloRequisitos;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedTituloObjetivos()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['tituloObjetivos'] = $this->tituloObjetivos;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }
    
    public function updatedTituloMasInformacion()
    {
        if ($this->editingIndex !== null) {
            $this->content['items'][$this->editingIndex]['tituloMasInformacion'] = $this->tituloMasInformacion;
            $this->hasChanges = true;
            $this->saveChanges();
        }
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.desplegable');
    }
} 