<div class="mx-auto p-6 bg-white rounded-lg shadow">
    <a href="{{ route('settings.profile') }}" class="inline-flex items-center mb-6 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded shadow-sm transition">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
        Volver a Perfil
    </a>
    <h2 class="text-2xl font-bold mb-6">Gestión de Usuarios</h2>
    <livewire:settings.users-list />
</div> 