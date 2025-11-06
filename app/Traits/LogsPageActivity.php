<?php

namespace App\Traits;

use App\Models\PageActivity;
use Illuminate\Support\Facades\Auth;

trait LogsPageActivity
{
    /**
     * Registra una actividad específica de un elemento
     */
    protected function logElementActivity($pageId, $actionType, $elementType, $elementData, $sectionName = null)
    {
        try {
            // Determinar descripción de la acción
            $actionText = match($actionType) {
                'element_added' => 'agregó',
                'element_edited' => 'modificó',
                'element_deleted' => 'eliminó',
                'element_moved' => 'movió',
                'element_copied' => 'copió',
                default => 'modificó'
            };

            // Generar descripción legible
            $description = $this->generateElementDescription($actionType, $elementType, $elementData, $sectionName);

            // Registrar la actividad
            PageActivity::create([
                'user_id' => Auth::id(),
                'page_id' => $pageId,
                'action_type' => $actionType,
                'section_name' => $sectionName,
                'components_used' => [$elementType],
                'description' => $description,
                'details' => [
                    'element_type' => $elementType,
                    'element_data' => $elementData,
                    'action_text' => $actionText,
                    'granular' => true // Para identificar actividades granulares
                ]
            ]);
        } catch (\Exception $e) {
            // Log error pero no interrumpir el flujo
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
    }

    /**
     * Genera una descripción legible para la actividad
     */
    private function generateElementDescription($actionType, $elementType, $elementData, $sectionName)
    {
        $elementName = $this->getElementDisplayName($elementType);
        $actionText = match($actionType) {
            'element_added' => 'agregó',
            'element_edited' => 'modificó',
            'element_deleted' => 'eliminó',
            'element_moved' => 'movió',
            'element_copied' => 'copió',
            default => 'modificó'
        };

        $section = $sectionName ? " en la sección \"$sectionName\"" : "";
        
        // Detalles específicos según el tipo de elemento
        $details = $this->getElementSpecificDetails($elementType, $elementData, $actionType);
        
        return "{$actionText} {$elementName}{$details}{$section}";
    }

    /**
     * Obtiene el nombre legible del tipo de elemento
     */
    private function getElementDisplayName($elementType)
    {
        return match($elementType) {
            'image' => 'una imagen',
            'video' => 'un video',
            'text' => 'un texto',
            'card' => 'una tarjeta',
            'button' => 'un botón',
            'desplegable' => 'un desplegable',
            'icon-text' => 'un icono con texto',
            'slider' => 'un slider',
            'section' => 'una sección',
            'info' => 'un bloque de información',
            'info-card' => 'una tarjeta informativa',
            'separator' => 'un separador',
            'menu' => 'un menú',
            'youtube' => 'un video de YouTube',
            'sena-tv' => 'un programa de SENA TV',
            'login' => 'un formulario de login',
            'video-section' => 'una sección de video',
            'playlist-videos' => 'una playlist de videos',
            'manuales-usuario' => 'manuales de usuario',
            'niveles' => 'niveles',
            'campesena-desplegable' => 'un desplegable campesino',
            default => "un elemento ({$elementType})"
        };
    }

    /**
     * Obtiene detalles específicos según el tipo de elemento y acción
     */
    private function getElementSpecificDetails($elementType, $elementData, $actionType)
    {
        if ($actionType === 'element_deleted') {
            return ''; // Para eliminaciones no necesitamos detalles adicionales
        }

        return match($elementType) {
            'image' => isset($elementData['src']) ? ' "' . basename($elementData['src']) . '"' : '',
            'video' => isset($elementData['src']) ? ' "' . basename($elementData['src']) . '"' : '',
            'text' => isset($elementData['content']) ? ' "' . \Str::limit(strip_tags($elementData['content']), 50) . '"' : '',
            'card' => isset($elementData['title']) ? ' "' . $elementData['title'] . '"' : '',
            'button' => isset($elementData['text']) ? ' "' . $elementData['text'] . '"' : '',
            'desplegable' => isset($elementData['title']) ? ' "' . $elementData['title'] . '"' : '',
            'youtube' => isset($elementData['videoId']) ? ' (ID: ' . $elementData['videoId'] . ')' : '',
            default => ''
        };
    }
}