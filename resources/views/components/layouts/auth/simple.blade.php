<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="auth-page">
    <head>
        @include('partials.head')
        <style>
            :root {
                --primary-color: #04324d;
                --accent-color: #39a900;
            }
            .auth-page {
                scroll-behavior: smooth;
            }
            body {
                background: linear-gradient(135deg, var(--primary-color), #031d2b);
                transition: background 0.5s ease;
            }
            .auth-container {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(10px);
                border-radius: 16px;
                border: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
            }
            .auth-container:hover {
                transform: translateY(-5px);
                box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            }
            .logo-container {
                background: var(--accent-color);
                border-radius: 50%;
                padding: 8px;
                transition: all 0.3s ease;
            }
            .logo-container:hover {
                transform: scale(1.1);
            }
            .auth-btn {
                background: var(--accent-color);
                color: white;
                transition: all 0.3s ease;
            }
            .auth-btn:hover {
                background: #2d8700;
                transform: translateY(-2px);
            }
            .page-transition {
                animation: fadeIn 0.5s ease;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body class="min-h-screen antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="auth-container flex w-full max-w-sm flex-col gap-2 p-8">
                <a href="" class="flex flex-col items-center gap-2 font-medium mb-4" wire:navigate>
                    <span class="logo-container flex h-12 w-12 items-center justify-center">
                        <x-app-logo-icon class="size-10 fill-current text-white" />
                    </span>
                    <span class="mt-3 text-xl font-bold text-white">{{ config('app.name', 'cms-zajuna') }}</span>
                </a>
                <div class="page-transition flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @fluxScripts
        <script>
            document.addEventListener('livewire:navigating', () => {
                document.querySelector('.page-transition').style.opacity = 0;
                document.querySelector('.page-transition').style.transform = 'translateY(20px)';
            });
            
            document.addEventListener('livewire:navigated', () => {
                document.querySelector('.page-transition').style.opacity = 1;
                document.querySelector('.page-transition').style.transform = 'translateY(0)';
            });
        </script>
    </body>
</html>
