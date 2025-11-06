<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\JossoAuthService;
use App\Services\LmsLoginService;
use Exception;

class ZajunaLoginController extends Controller
{
    protected $jossoService;
    protected $lmsService;
    
    public function __construct(JossoAuthService $jossoService, LmsLoginService $lmsService)
    {
        $this->jossoService = $jossoService;
        $this->lmsService = $lmsService;
    }
    
    /**
     * Maneja el login de estudiantes de Zajuna
     */
    public function loginStudent(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'typeDocument' => 'required|string',
            'document' => 'required|string|min:6',
            'password' => 'required|string|min:6',
        ], [
            'typeDocument.required' => 'El tipo de documento es obligatorio.',
            'document.required' => 'El número de documento es obligatorio.',
            'document.min' => 'El número de documento debe tener al menos 6 caracteres.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ]);
        
        try {
            // Autenticar con JOSSO
            $authResult = $this->jossoService->authenticateUser(
                $request->typeDocument,
                $request->document,
                $request->password
            );
            
            // Generar datos para LMS
            $lmsFormData = $this->lmsService->generateLmsLoginForm(
                $request->document,
                $request->password,
                $request->typeDocument
            );
            
            // Generar HTML de auto-submit
            $autoSubmitHtml = $this->lmsService->generateAutoSubmitHtml($lmsFormData);
            
            // Retornar HTML para auto-submit
            return response($autoSubmitHtml)->header('Content-Type', 'text/html');
            
        } catch (Exception $e) {
            // Redirigir de vuelta con error
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
} 