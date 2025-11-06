<x-layouts.landing>
    @auth
    <a href="{{ route('dashboard.editor') }}" style="position: fixed; top: 24px; right: 24px; z-index: 9999;" class="bg-gray-800 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 hover:bg-gray-700 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        Volver al editor
    </a>
    @endauth
    <livewire:landing.body :pageContent="$pageData" />
</x-layouts.landing>

