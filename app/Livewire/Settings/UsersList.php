<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UsersList extends Component
{
    use WithPagination;
    public $name, $email, $user_id, $isEditing = false, $password;
    public $selectedRole = '';
    public $roles = [];
    public $search = '';
    public $perPage = 10;
    public $showDeleteModal = false;
    public $userToDelete = null;
    public $message = '';
    public $messageType = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'nullable|string|min:6',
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
        $this->user_id = null;
        $this->isEditing = false;
        $this->resetErrorBag();
    }

    public function createUser()
    {
        $this->validate();
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password ?: 'password'),
        ]);
        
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
        $this->selectedRole = $user->roles->first() ? $user->roles->first()->name : '';
        $this->isEditing = true;
        
        // Scroll suave hacia el formulario
        $this->dispatch('scroll-to-form');
    }

    public function updateUser()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user_id,
            'password' => 'nullable|string|min:6',
        ]);
        $user = User::findOrFail($this->user_id);
        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];
        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }
        $user->update($data);
        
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