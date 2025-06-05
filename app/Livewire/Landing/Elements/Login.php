<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Login extends Component
{
    public $content;
    
    // Propiedades para el formulario de estudiantes
    public $typeDocument = 'Cedula de Ciudadania';
    public $document = '';
    public $password = '';
    
    // Propiedades para el formulario de administrativos
    public $adminUser = '';
    public $adminPassword = '';
    
    // Control de errores
    public $errorMessage = '';
    public $showError = false;
    
    // Control de formularios
    public $showStudentForm = true;
    
    public function mount()
    {
        // Verificar si hay error en la sesión
        if (session()->has('error')) {
            $this->showError = true;
            $this->errorMessage = session('error');
        }
        
        // Verificar si hay error en la URL (para compatibilidad)
        if (request()->has('error')) {
            $this->showError = true;
            $this->errorMessage = request()->get('error');
        }
    }
    
    public function toggleForm($formType)
    {
        $this->showStudentForm = ($formType === 'students');
        $this->clearForm();
    }
    
    public function clearForm()
    {
        $this->reset(['document', 'password', 'adminUser', 'adminPassword', 'errorMessage', 'showError']);
    }
    
    public function loginAdmin()
    {
        // Redirigir al login administrativo existente
        return redirect()->route('login');
    }
    
    public function render()
    {
        return view('livewire.landing.elements.login');
    }
}
