<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VideoStreamController extends Controller
{
    public function stream(Request $request, $disk = 'public', $path = null)
    {
        // Validar que el disco existe
        if (!in_array($disk, ['public', 'local'])) {
            abort(404);
        }

        // Decodificar la ruta del archivo
        $filePath = base64_decode($path);
        
        // Verificar que el archivo existe
        if (!Storage::disk($disk)->exists($filePath)) {
            abort(404);
        }

        // Obtener información del archivo
        $fullPath = Storage::disk($disk)->path($filePath);
        $fileSize = Storage::disk($disk)->size($filePath);
        $mimeType = $this->getMimeType($filePath);

        // Verificar que es un archivo de video
        if (!str_starts_with($mimeType, 'video/')) {
            abort(404);
        }

        // Configurar headers para streaming de video
        $headers = [
            'Content-Type' => $mimeType,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
        ];

        // Manejar range requests para video streaming
        $range = $request->header('Range');
        
        if ($range) {
            return $this->streamRangeResponse($fullPath, $fileSize, $range, $headers);
        }

        // Respuesta completa del archivo
        $headers['Content-Length'] = $fileSize;
        
        return new StreamedResponse(function() use ($fullPath) {
            $stream = fopen($fullPath, 'rb');
            fpassthru($stream);
            fclose($stream);
        }, 200, $headers);
    }

    private function streamRangeResponse($filePath, $fileSize, $range, $headers)
    {
        // Parsear el header Range
        if (!preg_match('/bytes=(\d*)-(\d*)/', $range, $matches)) {
            return response('Invalid range', 416);
        }

        $start = $matches[1] !== '' ? intval($matches[1]) : 0;
        $end = $matches[2] !== '' ? intval($matches[2]) : $fileSize - 1;

        // Validar el rango
        if ($start > $end || $start >= $fileSize || $end >= $fileSize) {
            return response('Invalid range', 416);
        }

        $contentLength = $end - $start + 1;

        // Headers para respuesta parcial
        $headers = array_merge($headers, [
            'Content-Length' => $contentLength,
            'Content-Range' => "bytes {$start}-{$end}/{$fileSize}",
        ]);

        return new StreamedResponse(function() use ($filePath, $start, $contentLength) {
            $stream = fopen($filePath, 'rb');
            fseek($stream, $start);
            
            $buffer = 8192; // 8KB buffer
            $bytesRemaining = $contentLength;
            
            while ($bytesRemaining > 0 && !feof($stream)) {
                $chunkSize = min($buffer, $bytesRemaining);
                echo fread($stream, $chunkSize);
                $bytesRemaining -= $chunkSize;
                
                if (ob_get_level()) {
                    ob_flush();
                }
                flush();
            }
            
            fclose($stream);
        }, 206, $headers);
    }

    private function getMimeType($filePath)
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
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
            default => 'video/mp4'
        };
    }
} 