@props(['message' => 'Error al cargar el componente'])

<div class="p-4 my-4 border border-red-200 rounded-lg bg-red-50 dark:bg-red-900/10 dark:border-red-800" role="alert">
    <div class="flex items-center">
        <svg class="w-5 h-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
        </svg>
        <div>
            <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                Error de componente
            </h3>
            <p class="text-sm text-red-700 dark:text-red-300 mt-1">
                {{ $message }}
            </p>
            @if (config('app.debug'))
                <p class="text-xs text-red-600 mt-2">
                    💡 Tip: Revisa los logs o limpia caché con <code>php artisan cache:clear</code>
                </p>
            @endif
        </div>
    </div>
</div>
