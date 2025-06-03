<x-layouts.landing>
    @auth
    <a href="{{ route('dashboard.editor') }}" style="position: fixed; top: 24px; right: 24px; z-index: 9999;" class="bg-gray-800 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 hover:bg-gray-700 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        Volver al editor
    </a>
    
    @if(isset($isPreview) && $isPreview)
    <div style="position: fixed; top: 24px; left: 24px; z-index: 9999;" class="bg-orange-500 text-white px-3 py-1 rounded-lg shadow-lg flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
        <span class="text-xs font-semibold">VISTA PREVIA</span>
    </div>
    @endif
    @endauth
    <livewire:landing.body :pageContent="$pageData" />
</x-layouts.landing>

