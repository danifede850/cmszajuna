<?php

namespace App\Helpers;

class HelpTextHelper
{
    /**
     * Obtiene un texto de ayuda por su clave
     * 
     * @param string $key La clave del texto de ayuda en formato dot notation (ej: 'sections.columns')
     * @param string $default Texto por defecto si no se encuentra la clave
     * @return string El texto de ayuda
     */
    public static function get(string $key, string $default = 'Información no disponible'): string
    {
        return config("help.{$key}", $default);
    }

    /**
     * Obtiene todos los textos de ayuda de una categoría
     * 
     * @param string $category La categoría (ej: 'sections', 'images', 'videos')
     * @return array Array con todos los textos de la categoría
     */
    public static function getCategory(string $category): array
    {
        return config("help.{$category}", []);
    }

    /**
     * Verifica si existe un texto de ayuda para la clave dada
     * 
     * @param string $key La clave a verificar
     * @return bool True si existe, false si no
     */
    public static function exists(string $key): bool
    {
        return config("help.{$key}") !== null;
    }

    /**
     * Genera un array con información para componentes de formulario
     * 
     * @param array $fields Array de campos con sus claves de ayuda
     * @return array Array con información de ayuda para cada campo
     */
    public static function getFieldsHelp(array $fields): array
    {
        $help = [];
        
        foreach ($fields as $field => $key) {
            $help[$field] = [
                'text' => self::get($key),
                'exists' => self::exists($key)
            ];
        }
        
        return $help;
    }

    /**
     * Obtiene todos los textos de ayuda disponibles
     * 
     * @return array Todos los textos de ayuda del sistema
     */
    public static function getAll(): array
    {
        return config('help', []);
    }
} 