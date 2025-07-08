<?php

namespace App\Helpers;

class VideoHelper
{
    /**
     * Generar URL de streaming para videos
     * 
     * @param string $path Ruta del archivo de video
     * @param string $disk Disco de almacenamiento (public, local)
     * @return string URL para streaming del video
     */
    public static function streamUrl($path, $disk = 'public')
    {
        // Verificar que es un archivo de video por extensión
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $videoExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'wmv', 'flv', 'm4v', 'mkv'];
        
        if (!in_array($extension, $videoExtensions)) {
            // Si no es video, devolver URL normal
            return \Storage::disk($disk)->url($path);
        }
        
        // Codificar la ruta en base64 para seguridad
        $encodedPath = base64_encode($path);
        
        return route('video.stream', [
            'disk' => $disk,
            'path' => $encodedPath
        ]);
    }
    
    /**
     * Verificar si un archivo es un video por su extensión
     * 
     * @param string $path Ruta del archivo
     * @return bool
     */
    public static function isVideo($path)
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $videoExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'wmv', 'flv', 'm4v', 'mkv'];
        
        return in_array($extension, $videoExtensions);
    }
    
    /**
     * Obtener el tipo MIME de un video por su extensión
     * 
     * @param string $path Ruta del archivo
     * @return string
     */
    public static function getMimeType($path)
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        
        return match($extension) {
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            'avi' => 'video/avi',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            'flv' => 'video/x-flv',
            'm4v' => 'video/mp4',
            'mkv' => 'video/x-matroska',
            default => 'application/octet-stream'
        };
    }
    
    /**
     * Generar URL optimizada según el tipo de archivo
     * 
     * @param string $path Ruta del archivo
     * @param string $disk Disco de almacenamiento
     * @return string URL optimizada
     */
    public static function optimizedUrl($path, $disk = 'public')
    {
        if (static::isVideo($path)) {
            return static::streamUrl($path, $disk);
        }
        
        // Para otros tipos de archivo, usar URL normal
        return \Storage::disk($disk)->url($path);
    }
} 