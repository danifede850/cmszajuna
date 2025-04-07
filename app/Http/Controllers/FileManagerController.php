<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FileManagerService;

class FileManagerController extends Controller
{
    protected FileManagerService $fileManagerService;

    public function __construct(FileManagerService $fileManagerService)
    {
        $this->fileManagerService = $fileManagerService;
    }

    /**
     * Mostrar la vista del gestor de archivos
     */
    public function index(Request $request)
    {
        $disk = $request->query('disk', 'public');
        $directory = $request->query('directory', '');
        
        return view('dashboard.filemanager', [
            'disk' => $disk,
            'directory' => $directory
        ]);
    }
} 