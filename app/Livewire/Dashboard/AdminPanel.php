<?php

namespace App\Livewire\Dashboard;

use App\Models\User;
use App\Models\Page;
use App\Models\PageActivity;
use App\Models\NavbarLink;
use Livewire\Component;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class AdminPanel extends Component
{
    public function render()
    {
        // Obtener usuarios
        $users = User::all();
        
        // Obtener páginas publicadas y en borrador
        $publishedPagesCount = NavbarLink::whereNotNull('page_id')
            ->where('active', true)
            ->count();
            
        $draftPagesCount = NavbarLink::whereNotNull('page_id')
            ->where('active', false)
            ->count();
            
        // Total de páginas en el menú de navegación
        $pagesCount = $publishedPagesCount + $draftPagesCount;
        
        // Obtener los IDs de páginas para consultas posteriores
        $pageIds = NavbarLink::whereNotNull('page_id')
            ->pluck('page_id')
            ->toArray();
        
        // Contar usuarios
        $usersCount = $users->count();
        
        // Contar archivos del gestor de archivos
        $filesCount = 0;
        $recentFiles = [];
        $folderStructure = [];
        $fileTypes = [
            'image' => 0,
            'document' => 0,
            'video' => 0,
            'audio' => 0,
            'other' => 0
        ];
        
        try {
            // Obtener todos los archivos y directorios del disco público
            $allFiles = Storage::disk('public')->allFiles();
            $allDirectories = Storage::disk('public')->allDirectories();
            
            // Contar archivos (excluyendo archivos de sistema)
            $validFiles = collect($allFiles)->filter(function ($file) {
                return !str_starts_with(basename($file), '.');
            });
            
            $filesCount = count($validFiles);
            
            // Contabilizar archivos por tipo
            foreach ($validFiles as $file) {
                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $type = $this->getFileType($extension);
                $fileTypes[$type]++;
            }
            
            // Procesar estructura de carpetas para mostrar en el panel
            $folderStructure = $this->processDirectoryStructure($allDirectories);
            
            // Obtener archivos recientes para actividad
            $recentFiles = $validFiles
                ->map(function ($path) {
                    try {
                        $lastModified = Storage::disk('public')->lastModified($path);
                        $size = Storage::disk('public')->size($path);
                        $extension = pathinfo($path, PATHINFO_EXTENSION);
                        
                        // Determinar el tipo de archivo
                        $type = $this->getFileType($extension);
                        
                        return [
                            'name' => basename($path),
                            'path' => $path,
                            'folder' => dirname($path) === '.' ? '' : dirname($path),
                            'url' => Storage::url($path),
                            'extension' => $extension,
                            'type' => $type,
                            'size' => $this->formatSize($size),
                            'last_modified' => $lastModified,
                            'last_modified_human' => Carbon::createFromTimestamp($lastModified)->diffForHumans(),
                        ];
                    } catch (\Exception $e) {
                        return null;
                    }
                })
                ->filter() // Eliminar los nulos
                ->sortByDesc('last_modified')
                ->take(4)
                ->values()
                ->all();
        } catch (\Exception $e) {
            // En caso de error
            $filesCount = 0;
            $recentFiles = [];
            $folderStructure = [];
        }
        
        // Debug: Verificar qué datos tenemos
        $allNavbarLinks = NavbarLink::all();
        $allPages = Page::all();
        
        // Obtener páginas con su estado real desde NavbarLink
        $navbarLinksWithPages = NavbarLink::whereNotNull('page_id')->with('page')->get();
        
        $recentPages = $navbarLinksWithPages->map(function ($navLink) {
            $page = $navLink->page;
            if (!$page) return null;
            
            return [
                'id' => $page->id,
                'name' => $page->name,
                'slug' => $page->slug,
                'is_homepage' => $page->is_homepage,
                'updated_at' => $page->updated_at,
                'status' => $navLink->active ? 'Publicada' : 'Borrador',
                'route' => $page->is_homepage ? '/' : '/' . $page->slug,
                'has_nav_link' => true
            ];
        })->filter()->sortByDesc('updated_at')->values();
        
        // Si no hay páginas, crear algunas por defecto de debug
        if ($recentPages->isEmpty() && $allPages->isNotEmpty()) {
            $recentPages = $allPages->map(function ($page) {
                return [
                    'id' => $page->id,
                    'name' => $page->name,
                    'slug' => $page->slug,
                    'is_homepage' => $page->is_homepage,
                    'updated_at' => $page->updated_at,
                    'status' => 'Borrador',
                    'route' => $page->is_homepage ? '/' : '/' . $page->slug,
                    'has_nav_link' => false
                ];
            })->sortByDesc('updated_at')->values();
        }
        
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

        // Obtener historial de actividades de páginas
        $pageActivities = [];
        try {
            if (Schema::hasTable('page_activities')) {
                $pageActivities = PageActivity::with(['user', 'page'])
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get()
                    ->map(function ($activity) {
                        // Manejar actividades granulares
                        if (in_array($activity->action_type, ['element_added', 'element_edited', 'element_deleted', 'element_moved', 'element_copied'])) {
                            $actionText = match ($activity->action_type) {
                                'element_added' => 'agregó',
                                'element_edited' => 'modificó',
                                'element_deleted' => 'eliminó',
                                'element_moved' => 'movió',
                                'element_copied' => 'copió',
                                default => 'modificó'
                            };
                        } else {
                            // Actividades tradicionales y nuevas
                            $actionText = match ($activity->action_type) {
                                'created' => 'creó',
                                'edited' => 'editó',
                                'deleted' => 'eliminó',
                                'status_changed' => 'cambió estado de',
                                'page_updated' => 'actualizó',
                                default => 'modificó'
                            };
                        }
                        
                        // Procesar los detalles de componentes si existen
                        $componentsDetails = [];
                        $isFirstSave = false;
                        
                        if (!empty($activity->details)) {
                            $details = $activity->details;
                            $componentsDetails = $details['components_details'] ?? [];
                            $isFirstSave = $details['is_first_save'] ?? false;
                        }
                        
                        return [
                            'id' => $activity->id,
                            'user' => [
                                'id' => $activity->user->id,
                                'name' => $activity->user->name,
                                'initials' => $activity->user->initials(),
                                'color' => $this->getUserColor($activity->user->id)
                            ],
                            'page' => [
                                'id' => $activity->page->id,
                                'name' => $activity->page->name,
                                'slug' => $activity->page->slug
                            ],
                            'action_type' => $activity->action_type,
                            'action_text' => $actionText,
                            'section_name' => $activity->section_name,
                            'components_used' => $activity->components_used ?? [],
                            'components_details' => $componentsDetails,
                            'is_first_save' => $isFirstSave,
                            'description' => $activity->description,
                            'created_at' => $activity->created_at,
                            'time_ago' => $activity->created_at->diffForHumans()
                        ];
                    });
            }
        } catch (\Exception $e) {
            // Si hay un error, simplemente mostramos una lista vacía
            $pageActivities = [];
        }

        return view('livewire.dashboard.admin-panel', [
            'users' => $usersForView,
            'pagesCount' => $pagesCount,
            'publishedPagesCount' => $publishedPagesCount,
            'draftPagesCount' => $draftPagesCount,
            'usersCount' => $usersCount,
            'filesCount' => $filesCount,
            'recentPages' => $recentPages,
            'recentFiles' => $recentFiles,
            'folderStructure' => $folderStructure,
            'fileTypes' => $fileTypes,
            'pageActivities' => $pageActivities,
            // Variables de debug
            'debugAllPages' => $allPages->count(),
            'debugAllNavbarLinks' => $allNavbarLinks->count(),
            'debugNavbarLinksWithPages' => $navbarLinksWithPages->count()
        ]);
    }
    
    /**
     * Determinar el tipo de archivo basado en su extensión
     */
    protected function getFileType($extension)
    {
        return match(strtolower($extension)) {
            'jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'bmp', 'tiff', 'ico' => 'image',
            'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'rtf', 'csv', 'md', 'html', 'htm', 'xml', 'json' => 'document',
            'mp4', 'mov', 'avi', 'webm', 'wmv', 'flv', 'mkv', '3gp', 'mpg', 'mpeg' => 'video',
            'mp3', 'wav', 'ogg', 'aac', 'm4a', 'flac', 'wma' => 'audio',
            default => 'other'
        };
    }
    
    /**
     * Procesar la estructura de directorios para mostrar en el panel
     */
    protected function processDirectoryStructure($directories)
    {
        $structure = [];
        $filesByDirectory = [];
        
        // Agrupar los directorios por su nivel
        foreach ($directories as $path) {
            $parts = explode('/', $path);
            $level = count($parts);
            
            // Contar archivos en este directorio
            $filesInDir = count(Storage::disk('public')->files($path));
            
            $structure[] = [
                'path' => $path,
                'name' => basename($path),
                'level' => $level,
                'files_count' => $filesInDir,
                'parent' => $level > 1 ? implode('/', array_slice($parts, 0, -1)) : null
            ];
            
            // Contabilizar archivos para mostrar estadísticas
            if ($filesInDir > 0) {
                $filesByDirectory[$path] = $filesInDir;
            }
        }
        
        // Ordenar por nivel y luego por nombre
        usort($structure, function($a, $b) {
            if ($a['level'] === $b['level']) {
                return strcmp($a['name'], $b['name']);
            }
            return $a['level'] <=> $b['level'];
        });
        
        // Tomar solo los 5 directorios principales con más archivos para mostrar en el panel
        arsort($filesByDirectory);
        $topDirectories = array_slice($filesByDirectory, 0, 5, true);
        
        $topFolders = [];
        foreach ($topDirectories as $path => $count) {
            $topFolders[] = [
                'path' => $path,
                'name' => basename($path),
                'files_count' => $count,
                'percent' => array_sum($filesByDirectory) > 0 
                    ? round(($count / array_sum($filesByDirectory)) * 100) 
                    : 0
            ];
        }
        
        return [
            'all' => $structure,
            'top' => $topFolders
        ];
    }
    
    /**
     * Formatear tamaño de archivo en unidades legibles
     */
    protected function formatSize($size)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }
        
        return round($size, 2) . ' ' . $units[$i];
    }
    
    /**
     * Determinar un color para el usuario basado en su ID
     */
    protected function getUserColor($userId)
    {
        $colors = ['blue', 'green', 'purple', 'amber', 'red', 'indigo', 'pink'];
        return $colors[$userId % count($colors)];
    }
} 