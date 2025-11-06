<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UsersList extends Component
{
    use WithPagination;
    public $name, $email, $user_id, $isEditing = false, $password;
    public $document_type, $document_number;
    public $selectedRole = '';
    public $roles = [];
    public $search = '';
    public $perPage = 10;
    public $showDeleteModal = false;
    public $userToDelete = null;
    public $message = '';
    public $messageType = '';

    protected $rules = [
        'name' => 'required|string|max:255|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s\.\-\']+$/u',
        'email' => 'required|email|unique:users,email',
        'password' => 'nullable|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
        'selectedRole' => 'required|exists:roles,name',
        'document_type' => 'nullable|string|in:CC,TI,CE,PEP,PPT',
        'document_number' => 'nullable|string|max:20|regex:/^[0-9]+$/|min:6',
    ];

    protected $messages = [
        'name.regex' => 'El nombre solo puede contener letras (incluye tildes), espacios, puntos, guiones y apostrofes.',
        'password.regex' => 'La contraseña debe contener al menos una mayúscula, una minúscula y un número.',
        'selectedRole.required' => 'Debes seleccionar un rol para el usuario.',
        'document_number.regex' => 'El número de documento debe contener solo números.',
        'document_number.min' => 'El número de documento debe tener al menos 6 dígitos.',
        'document_number.unique' => 'Ya existe un usuario con ese tipo y número de documento.',
    ];

    public function mount()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'No tienes permisos para acceder a esta página.');
        }
        $this->roles = Role::all();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->document_type = '';
        $this->document_number = '';
        $this->user_id = null;
        $this->isEditing = false;
        $this->resetErrorBag();
    }

    public function createUser()
    {
        $this->validate(array_merge($this->rules, [
            'document_number' => [
                'nullable', 'string', 'max:20', 'regex:/^[0-9]+$/', 'min:6',
                Rule::unique('users', 'document_number')->where(fn ($q) => $q->where('document_type', $this->document_type)),
            ],
        ]));
        try {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => bcrypt($this->password ?: 'password'),
                'document_type' => $this->document_type ?: null,
                'document_number' => $this->document_number ?: null,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Manejar violación de índice único (document_type + document_number)
            $this->addError('document_number', 'Ya existe un usuario con ese tipo y número de documento.');
            return;
        }
        
        if ($this->selectedRole) {
            $user->assignRole($this->selectedRole);
        }
        
        $this->resetForm();
        $this->showMessage("Usuario '$user->name' creado exitosamente", 'success');
        // No resetear la página para mantener la vista actual
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = '';
        $this->document_type = $user->document_type ?? '';
        $this->document_number = $user->document_number ?? '';
        $this->selectedRole = $user->roles->first() ? $user->roles->first()->name : '';
        $this->isEditing = true;
        
        // Scroll suave hacia el formulario
        $this->dispatch('scroll-to-form');
    }

    public function updateUser()
    {
        $this->validate([
            'name' => 'required|string|max:255|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s\.\-\']+$/u',
            'email' => 'required|email|unique:users,email,' . $this->user_id,
            'password' => 'nullable|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            'selectedRole' => 'required|exists:roles,name',
            'document_type' => 'nullable|string|in:CC,TI,CE,PEP,PPT',
            'document_number' => [
                'nullable', 'string', 'max:20', 'regex:/^[0-9]+$/', 'min:6',
                Rule::unique('users', 'document_number')
                    ->ignore($this->user_id)
                    ->where(fn ($q) => $q->where('document_type', $this->document_type)),
            ],
        ]);
        $user = User::findOrFail($this->user_id);
        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'document_type' => $this->document_type ?: null,
            'document_number' => $this->document_number ?: null,
        ];
        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }
        try {
            $user->update($data);
        } catch (\Illuminate\Database\QueryException $e) {
            $this->addError('document_number', 'Ya existe un usuario con ese tipo y número de documento.');
            return;
        }
        
        // Actualizar rol
        $user->syncRoles([$this->selectedRole]);
        
        $this->resetForm();
        $this->showMessage("Usuario '$user->name' actualizado exitosamente", 'success');
        // No resetear la página para mantener la vista actual
    }

    public function confirmDelete($id)
    {
        try {
            \Log::info("Intentando eliminar usuario con ID: " . $id);
            $this->userToDelete = User::findOrFail($id);
            $this->showDeleteModal = true;
            \Log::info("Modal de eliminación mostrado para usuario: " . $this->userToDelete->name);
        } catch (\Exception $e) {
            \Log::error("Error en confirmDelete: " . $e->getMessage());
            $this->showMessage("Error al preparar la eliminación: " . $e->getMessage(), 'error');
        }
    }

    public function deleteUserConfirmed()
    {
        \Log::info("deleteUserConfirmed ejecutado");
        
        if ($this->userToDelete) {
            try {
                \Log::info("Usuario a eliminar: " . $this->userToDelete->name . " (ID: " . $this->userToDelete->id . ")");
                
                // Verificar que no sea el usuario actual
                if ($this->userToDelete->id === auth()->id()) {
                    \Log::info("Intento de eliminar usuario actual - bloqueado");
                    $this->showMessage("No puedes eliminar tu propio usuario", 'error');
                    $this->cancelDelete();
                    return;
                }

                $userName = $this->userToDelete->name;
                
                // Eliminar el usuario
                $this->userToDelete->delete();
                \Log::info("Usuario eliminado exitosamente: " . $userName);
                
                $this->showDeleteModal = false;
                $this->userToDelete = null;
                $this->showMessage("Usuario '$userName' eliminado exitosamente", 'success');
                
                // Refrescar la lista después de eliminar
                $this->resetPage();
                
            } catch (\Exception $e) {
                \Log::error("Error en deleteUserConfirmed: " . $e->getMessage());
                $this->showMessage("Error al eliminar el usuario: " . $e->getMessage(), 'error');
                $this->cancelDelete();
            }
        } else {
            \Log::error("deleteUserConfirmed: userToDelete es null");
            $this->showMessage("Error: No se pudo identificar el usuario a eliminar", 'error');
            $this->cancelDelete();
        }
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->userToDelete = null;
    }

    public function showMessage($message, $type = 'success')
    {
        $this->message = $message;
        $this->messageType = $type;
    }



    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = User::query();
        
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }
        
        // Removemos el filtro por selectedRole ya que se usa solo para el formulario
        // if ($this->selectedRole) {
        //     $query->whereHas('roles', function($q) {
        //         $q->where('name', $this->selectedRole);
        //     });
        // }
        
        $users = $query->with('roles')->paginate($this->perPage);
        
        return view('livewire.settings.users-list', compact('users'));
    }
} 