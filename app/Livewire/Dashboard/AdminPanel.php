<?php

namespace App\Livewire\Dashboard;

use App\Models\User;
use App\Models\Page;
use Livewire\Component;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class AdminPanel extends Component
{
    public function render()
    {
        // Obtener usuarios
        $users = User::all();
        
        // Contar páginas
        $pagesCount = Page::count();
        
        // Contar usuarios
        $usersCount = $users->count();
        
        // Contar archivos en el almacenamiento público
        $filesCount = collect(Storage::disk('public')->allFiles())
            ->filter(function ($file) {
                // Excluir archivos ocultos y de sistema
                return !str_starts_with(basename($file), '.');
            })
            ->count();
            
        // Simulando visitas (en una app real vendría de una tabla de analytics)
        $visitsCount = rand(100, 200);
        
        // Obtener páginas recientes
        $recentPages = Page::orderBy('updated_at', 'desc')
            ->take(4)
            ->get()
            ->map(function ($page) {
                return [
                    'id' => $page->id,
                    'name' => $page->name,
                    'slug' => $page->slug,
                    'is_homepage' => $page->is_homepage,
                    'updated_at' => $page->updated_at,
                    'status' => 'Publicada', // Asumiendo que todas están publicadas
                    'route' => $page->is_homepage ? '/' : '/' . $page->slug
                ];
            });
        
        // Procesar usuarios para la vista
        $usersForView = $users->map(function ($user) {
            $lastActive = [
                'online' => now()->subMinutes(rand(0, 180)),
            ];

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'initials' => $user->initials(),
                'role' => $user->id === 1 ? 'Administrador' : 'Editor', // Simplificado
                'isOnline' => $lastActive['online']->diffInMinutes(now()) < 15,
                'lastActive' => $lastActive['online']
            ];
        });

        return view('livewire.dashboard.admin-panel', [
            'users' => $usersForView,
            'pagesCount' => $pagesCount,
            'usersCount' => $usersCount,
            'filesCount' => $filesCount,
            'visitsCount' => $visitsCount,
            'recentPages' => $recentPages
        ]);
    }
} 