<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\NavbarLink;
use App\Models\User;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Muestra el panel de control con datos reales.
     */
    public function index()
    {
        // Obtener las estadísticas
        $stats = [
            'pages' => Page::count(),
            'users' => User::count(),
            'media' => Slide::count(),
            'navbar_items' => NavbarLink::count(),
        ];

        // Obtener tendencias (cambios en el último mes)
        $lastMonth = Carbon::now()->subMonth();
        $trends = [
            'pages' => Page::where('created_at', '>=', $lastMonth)->count(),
            'users' => User::where('created_at', '>=', $lastMonth)->count(),
            'media' => Slide::where('created_at', '>=', $lastMonth)->count(),
            'navbar_items' => NavbarLink::where('created_at', '>=', $lastMonth)->count(),
        ];

        // Obtener actividad reciente
        $recentActivity = $this->getRecentActivity();

        // Obtener todos los elementos de navegación ordenados por fecha de creación
        $navItems = NavbarLink::orderBy('created_at', 'desc')
            ->get(['id', 'name', 'url', 'created_at', 'updated_at']);

        return view('dashboard', compact('stats', 'trends', 'recentActivity', 'navItems'));
    }

    /**
     * Elimina un elemento de navegación.
     */
    public function deleteNavItem($id)
    {
        try {
            $navItem = NavbarLink::findOrFail($id);
            $navItem->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Elemento de navegación eliminado correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el elemento de navegación: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Obtiene elementos de navegación filtrados (para búsqueda).
     */
    public function getNavItems(Request $request)
    {
        $query = $request->input('query', '');
        
        $navItems = NavbarLink::when($query, function ($queryBuilder) use ($query) {
                return $queryBuilder->where('name', 'like', '%' . $query . '%')
                                   ->orWhere('url', 'like', '%' . $query . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get(['id', 'name', 'url', 'created_at', 'updated_at']);
            
        return response()->json($navItems);
    }

    /**
     * Obtiene la actividad reciente combinando cambios en diferentes modelos.
     */
    private function getRecentActivity()
    {
        // Obtener las páginas más recientes
        $recentPages = Page::orderBy('created_at', 'desc')
            ->limit(3)
            ->get(['id', 'name', 'created_at'])
            ->map(function ($page) {
                return [
                    'type' => 'page_created',
                    'name' => $page->name,
                    'date' => $page->created_at,
                    'user' => 'Sistema', // Idealmente esto vendría de una relación user_id
                ];
            });

        // Obtener los usuarios más recientes
        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(3)
            ->get(['id', 'name', 'created_at'])
            ->map(function ($user) {
                return [
                    'type' => 'user_created',
                    'name' => $user->name,
                    'date' => $user->created_at,
                    'user' => 'Sistema',
                ];
            });

        // Obtener las actualizaciones de páginas más recientes
        $recentUpdates = Page::orderBy('updated_at', 'desc')
            ->whereRaw('created_at != updated_at') // Solo actualización, no creación
            ->limit(3)
            ->get(['id', 'name', 'updated_at'])
            ->map(function ($page) {
                return [
                    'type' => 'page_updated',
                    'name' => $page->name,
                    'date' => $page->updated_at,
                    'user' => 'Editor', // Idealmente esto vendría de una relación user_id
                ];
            });
            
        // Obtener elementos de navegación recientes
        $recentNavItems = NavbarLink::orderBy('created_at', 'desc')
            ->limit(3)
            ->get(['id', 'name', 'created_at'])
            ->map(function ($navItem) {
                return [
                    'type' => 'nav_created',
                    'name' => $navItem->name,
                    'date' => $navItem->created_at,
                    'user' => Auth::user() ? Auth::user()->name : 'Sistema',
                ];
            });

        // Combinar los resultados y ordenar por fecha
        return collect()
            ->merge($recentPages)
            ->merge($recentUsers)
            ->merge($recentUpdates)
            ->merge($recentNavItems) // Añadir los elementos de navegación a la actividad reciente
            ->sortByDesc('date')
            ->take(5) // Aumentamos a 5 para mostrar más actividad
            ->values();
    }
} 