<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OptimizeResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Solo optimizar respuestas HTML
        if ($response->headers->get('Content-Type') && 
            strpos($response->headers->get('Content-Type'), 'text/html') !== false) {
            
            // Minificar HTML solo en producción
            if (app()->environment('production')) {
                $content = $response->getContent();
                $content = $this->minifyHtml($content);
                $response->setContent($content);
            }

            // Añadir headers de cache para assets estáticos
            if ($this->isStaticAsset($request)) {
                $response->headers->set('Cache-Control', 'public, max-age=2592000'); // 30 días
                $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 2592000) . ' GMT');
            }

            // Headers de seguridad y rendimiento
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('X-Frame-Options', 'DENY');
            $response->headers->set('X-XSS-Protection', '1; mode=block');
            $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        }

        return $response;
    }

    /**
     * Minifica el HTML eliminando espacios innecesarios
     */
    private function minifyHtml(string $html): string
    {
        // Preservar contenido de <pre>, <code>, <textarea>, <script>
        $preserveTags = ['pre', 'code', 'textarea', 'script'];
        $preserved = [];
        
        foreach ($preserveTags as $tag) {
            $html = preg_replace_callback(
                "/<{$tag}[^>]*>.*?<\/{$tag}>/is",
                function ($matches) use (&$preserved) {
                    $key = '___PRESERVE_' . count($preserved) . '___';
                    $preserved[$key] = $matches[0];
                    return $key;
                },
                $html
            );
        }

        // Minificar
        $html = preg_replace('/\s+/', ' ', $html);
        $html = preg_replace('/>\s+</', '><', $html);
        $html = trim($html);

        // Restaurar contenido preservado
        foreach ($preserved as $key => $content) {
            $html = str_replace($key, $content, $html);
        }

        return $html;
    }

    /**
     * Determina si la request es para un asset estático
     */
    private function isStaticAsset(Request $request): bool
    {
        $path = $request->path();
        $extensions = ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'woff', 'woff2', 'ttf', 'eot'];
        
        foreach ($extensions as $ext) {
            if (str_ends_with($path, ".{$ext}")) {
                return true;
            }
        }
        
        return false;
    }
} 