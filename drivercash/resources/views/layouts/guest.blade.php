<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Early Theme Initialization (prevents flash) -->
        <script>
            (function () {
                const savedTheme = localStorage.getItem('drivercash_theme') || 'dark';
                const root = document.documentElement;
                if (savedTheme === 'light') {
                    root.classList.remove('dark');
                } else {
                    root.classList.add('dark');
                }
            })();
        </script>

        <title>{{ config('app.name', 'DriverCash') }} — Online Driver Finance</title>

        <!-- Progressive Web App (PWA) Meta & Manifest -->
        <link rel="manifest" href="/manifest.json">
        <meta name="theme-color" content="#111827">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="application-name" content="DriverCash">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="DriverCash">
        <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192x192.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
        </style>
    </head>
    <body class="bg-[#0B1120] text-slate-100 antialiased min-h-screen flex flex-col justify-center items-center p-4">
        <div class="w-full sm:max-w-md">
            <div class="flex flex-col items-center mb-6">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-400 flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-emerald-500/25 mb-3">
                    DC
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-white flex items-center gap-1.5">
                    Driver<span class="text-emerald-400">Cash</span>
                </h1>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-400/90 mt-1">ONLINE DRIVER FINANCE</p>
                <p class="text-xs text-slate-400 mt-0.5 text-center">{{ __('modules.auth.tagline_sub') }}</p>
            </div>

            <div class="w-full bg-[#1E293B] border border-slate-800 rounded-2xl shadow-xl p-6 sm:p-8">
                {{ $slot }}
            </div>

            <!-- Guest Install App Button (Visible if browser supports PWA install) -->
            <div id="pwaGuestInstallContainer" class="mt-4 hidden text-center">
                <button type="button" onclick="triggerGuestPwaInstall()" 
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-emerald-400 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Install DriverCash App</span>
                </button>
            </div>
        </div>

        <script>
            // Register Service Worker
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js', { scope: '/' });
                });
            }

            // Install prompt handler
            let deferredGuestPrompt = null;
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredGuestPrompt = e;
                const container = document.getElementById('pwaGuestInstallContainer');
                if (container) container.classList.remove('hidden');
            });

            async function triggerGuestPwaInstall() {
                if (!deferredGuestPrompt) return;
                deferredGuestPrompt.prompt();
                const { outcome } = await deferredGuestPrompt.userChoice;
                if (outcome === 'accepted') {
                    const container = document.getElementById('pwaGuestInstallContainer');
                    if (container) container.classList.add('hidden');
                }
                deferredGuestPrompt = null;
            }

            window.addEventListener('appinstalled', () => {
                const container = document.getElementById('pwaGuestInstallContainer');
                if (container) container.classList.add('hidden');
            });
        </script>
    </body>
</html>
