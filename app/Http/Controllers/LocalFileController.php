<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LocalFileController extends Controller
{
    /**
     * Descargar archivo del almacenamiento local
     */
    public function download(Request $request, $filename)
    {
        // Decodificar el nombre del archivo (en caso de que tenga caracteres especiales)
        $filename = urldecode($filename);
        
        // Verificar que el archivo existe en el disco local
        if (!Storage::disk('local')->exists($filename)) {
            abort(404, 'Archivo no encontrado');
        }
        
        // Obtener la ruta completa del archivo
        $filePath = Storage::disk('local')->path($filename);
        
        // Obtener información del archivo
        $fileSize = Storage::disk('local')->size($filename);
        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';
        $originalName = basename($filename);
        
        // Crear la respuesta de descarga
        return Response::make(Storage::disk('local')->get($filename), 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . $originalName . '"',
            'Content-Length' => $fileSize,
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Pragma' => 'public',
        ]);
    }
    
    /**
     * Servir archivo para visualización (solo para usuarios autenticados)
     */
    public function serve(Request $request, $filename)
    {
        // Verificar que el usuario esté autenticado
        if (!auth()->check()) {
            abort(403, 'Acceso denegado');
        }
        
        // Decodificar el nombre del archivo
        $filename = urldecode($filename);
        
        // Verificar que el archivo existe
        if (!Storage::disk('local')->exists($filename)) {
            abort(404, 'Archivo no encontrado');
        }
        
        // Obtener información del archivo
        $filePath = Storage::disk('local')->path($filename);
        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';
        $fileSize = Storage::disk('local')->size($filename);
        
        // Para imágenes y PDFs, mostrar inline
        $disposition = 'inline';
        if (str_starts_with($mimeType, 'application/') && !str_contains($mimeType, 'pdf')) {
            $disposition = 'attachment';
        }
        
        // Crear respuesta con streaming para archivos grandes
        return new StreamedResponse(function () use ($filePath) {
            $file = fopen($filePath, 'rb');
            fpassthru($file);
            fclose($file);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => $fileSize,
            'Content-Disposition' => $disposition . '; filename="' . basename($filename) . '"',
            'Cache-Control' => 'private, max-age=3600',
            'Accept-Ranges' => 'bytes',
        ]);
    }
    
    /**
     * Listar archivos del almacenamiento local (API)
     */
    public function list(Request $request): JsonResponse
    {
        // Verificar permisos
        if (!auth()->check()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        
        $directory = $request->get('directory', '');
        
        try {
            // Obtener archivos y directorios
            $files = Storage::disk('local')->files($directory);
            $directories = Storage::disk('local')->directories($directory);
            
            $fileList = [];
            
            // Procesar archivos
            foreach ($files as $file) {
                $fileList[] = [
                    'name' => basename($file),
                    'path' => $file,
                    'type' => 'file',
                    'size' => $this->formatSize(Storage::disk('local')->size($file)),
                    'size_bytes' => Storage::disk('local')->size($file),
                    'last_modified' => Storage::disk('local')->lastModified($file),
                    'mime_type' => mime_content_type(Storage::disk('local')->path($file)),
                    'download_url' => route('local-file.download', ['filename' => urlencode($file)]),
                    'serve_url' => route('local-file.serve', ['filename' => urlencode($file)]),
                ];
            }
            
            // Procesar directorios
            foreach ($directories as $dir) {
                $fileList[] = [
                    'name' => basename($dir),
                    'path' => $dir,
                    'type' => 'directory',
                    'size' => '-',
                    'size_bytes' => 0,
                    'last_modified' => null,
                    'mime_type' => 'directory',
                ];
            }
            
            return response()->json([
                'success' => true,
                'current_directory' => $directory,
                'items' => $fileList,
                'total_files' => count($files),
                'total_directories' => count($directories),
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al listar archivos: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Obtener información de un archivo específico
     */
    public function info(Request $request, $filename): JsonResponse
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        
        $filename = urldecode($filename);
        
        if (!Storage::disk('local')->exists($filename)) {
            return response()->json(['error' => 'Archivo no encontrado'], 404);
        }
        
        try {
            $filePath = Storage::disk('local')->path($filename);
            $mimeType = mime_content_type($filePath);
            
            $info = [
                'name' => basename($filename),
                'path' => $filename,
                'full_path' => $filePath,
                'size' => $this->formatSize(Storage::disk('local')->size($filename)),
                'size_bytes' => Storage::disk('local')->size($filename),
                'last_modified' => Storage::disk('local')->lastModified($filename),
                'last_modified_human' => date('d/m/Y H:i:s', Storage::disk('local')->lastModified($filename)),
                'mime_type' => $mimeType,
                'extension' => pathinfo($filename, PATHINFO_EXTENSION),
                'is_image' => str_starts_with($mimeType, 'image/'),
                'is_video' => str_starts_with($mimeType, 'video/'),
                'is_audio' => str_starts_with($mimeType, 'audio/'),
                'is_pdf' => $mimeType === 'application/pdf',
                'download_url' => route('local-file.download', ['filename' => urlencode($filename)]),
                'serve_url' => route('local-file.serve', ['filename' => urlencode($filename)]),
            ];
            
            return response()->json([
                'success' => true,
                'file' => $info
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al obtener información: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Formatear tamaño de archivo
     */
    private function formatSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
} 