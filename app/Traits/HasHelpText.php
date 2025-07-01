<?php

namespace App\Traits;

use App\Helpers\HelpTextHelper;

/**
 * Trait HasHelpText
 * 
 * Proporciona métodos para manejar textos de ayuda en componentes Livewire.
 */
trait HasHelpText
{
    /**
     * Obtiene un texto de ayuda específico
     * 
     * @param string $key Clave del texto de ayuda
     * @param string $default Texto por defecto
     * @return string
     */
    public function getHelpText(string $key, string $default = 'Información no disponible'): string
    {
        return HelpTextHelper::get($key, $default);
    }

    /**
     * Obtiene textos de ayuda para múltiples campos
     * 
     * @param array $fields Array de campos ['field' => 'help.key']
     * @return array
     */
    public function getFieldsHelp(array $fields): array
    {
        return HelpTextHelper::getFieldsHelp($fields);
    }

    /**
     * Obtiene todos los textos de una categoría
     * 
     * @param string $category Categoría de textos
     * @return array
     */
    public function getCategoryHelp(string $category): array
    {
        return HelpTextHelper::getCategory($category);
    }

    /**
     * Verifica si existe un texto de ayuda
     * 
     * @param string $key Clave a verificar
     * @return bool
     */
    public function hasHelpText(string $key): bool
    {
        return HelpTextHelper::exists($key);
    }

    /**
     * Genera array de ayuda para un formulario específico
     * 
     * @return array Array con textos de ayuda organizados
     */
    public function getFormHelp(): array
    {
        // Este método puede ser sobrescrito en las clases que usen el trait
        // para proporcionar ayuda específica del formulario
        return [];
    }

    /**
     * Obtiene ayuda contextual basada en el tipo de componente
     * 
     * @param string $componentType Tipo de componente (section, image, video, etc.)
     * @return array
     */
    public function getComponentHelp(string $componentType): array
    {
        return match($componentType) {
            'section' => $this->getCategoryHelp('sections'),
            'image' => $this->getCategoryHelp('images'),
            'video' => $this->getCategoryHelp('videos'),
            'menu' => $this->getCategoryHelp('menus'),
            'separator' => $this->getCategoryHelp('separators'),
            'slider' => $this->getCategoryHelp('sliders'),
            default => []
        };
    }

    /**
     * Obtiene textos de ayuda con fallback a textos generales
     * 
     * @param string $specificKey Clave específica
     * @param string $generalKey Clave general como fallback
     * @return string
     */
    public function getHelpWithFallback(string $specificKey, string $generalKey): string
    {
        if ($this->hasHelpText($specificKey)) {
            return $this->getHelpText($specificKey);
        }
        
        return $this->getHelpText($generalKey, 'Ayuda disponible próximamente');
    }
} 