<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreservePreviewMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si es una request de vista previa, almacenar en sesión
        if ($request->get('preview') === 'editor') {
            session(['is_preview_mode' => true]);
        }
        
        $response = $next($request);
        
        // Si estamos en modo preview y la respuesta es una redirección,
        // añadir el parámetro preview=editor a la URL de destino
        if (session('is_preview_mode') && $response instanceof \Illuminate\Http\RedirectResponse) {
            $location = $response->getTargetUrl();
            
            // Solo modificar si no es una URL externa
            if (!str_contains($location, '://') || str_contains($location, request()->getHost())) {
                $separator = str_contains($location, '?') ? '&' : '?';
                $newLocation = $location . $separator . 'preview=editor';
                $response->setTargetUrl($newLocation);
            }
        }
        
        return $response;
    }
}
