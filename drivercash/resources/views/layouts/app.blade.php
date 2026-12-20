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

            window.applyDriverCashTheme = function (theme) {
                const normalized = theme === 'light' ? 'light' : 'dark';
                localStorage.setItem('drivercash_theme', normalized);
                const root = document.documentElement;
                if (normalized === 'light') {
                    root.classList.remove('dark');
                } else {
                    root.classList.add('dark');
                }
                const metaTheme = document.querySelector('meta[name="theme-color"]');
                if (metaTheme) {
                    metaTheme.setAttribute('content', normalized === 'light' ? '#F8FAFC' : '#111827');
                }
                window.dispatchEvent(new CustomEvent('drivercash:theme-changed', { detail: { theme: normalized } }));
            };
        </script>

        <title>{{ $title ?? 'DriverCash' }} — Online Driver Finance</title>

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
        <link rel="icon" type="image/png" sizes="512x512" href="/icons/icon-512x512.png">

        <!-- Google Fonts: Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-[#070B14] text-slate-100 antialiased min-h-screen selection:bg-emerald-500 selection:text-slate-950" x-data="{ sidebarOpen: false }">
        <div class="flex min-h-screen">
            <!-- Mobile Backdrop -->
            <div x-show="sidebarOpen"
                 x-cloak
                 @click="sidebarOpen = false"
                 x-transition:enter="transition-opacity ease-linear duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-40 bg-black/75 backdrop-blur-sm lg:hidden"></div>

            <!-- SaaS Sidebar -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                   class="fixed inset-y-0 left-0 z-50 w-[264px] bg-[#0B1120] border-r border-slate-800/70 flex flex-col transition-transform duration-300 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:shrink-0">

                <!-- Brand Header -->
                <div class="h-[72px] flex items-center justify-between px-5 border-b border-slate-800/70 shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 via-emerald-500 to-teal-600 flex items-center justify-center text-slate-950 font-extrabold text-sm shadow-lg shadow-emerald-500/20 ring-1 ring-emerald-300/30 group-hover:scale-105 transition-transform">
                            DC
                        </div>
                        <div class="leading-tight">
                            <span class="font-extrabold text-[17px] tracking-tight text-white flex items-center">
                                Driver<span class="text-emerald-400">Cash</span>
                            </span>
                            <span class="text-[9px] uppercase tracking-[0.16em] text-slate-400 font-semibold block mt-0.5">Online Driver Finance</span>
                        </div>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800/80 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Grouped Navigation Menu -->
                <nav class="flex-1 px-3.5 py-5 space-y-5 overflow-y-auto">
                    <!-- Group: Ringkasan -->
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">{{ __('Ringkasan') }}</p>
                        <div class="space-y-1">
                            <a href="{{ route('dashboard') }}"
                               class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/50 border border-transparent' }}">
                                @if(request()->routeIs('dashboard'))
                                    <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-emerald-400"></span>
                                @endif
                                <div class="w-7 h-7 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-emerald-500/15 text-emerald-400' : 'bg-slate-800/70 text-slate-400' }} flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                    </svg>
                                </div>
                                <span>{{ __('Dashboard') }}</span>
                            </a>
                        </div>
                    </div>

                    <!-- Group: Transaksi & Dompet -->
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">{{ __('Transaksi & Dompet') }}</p>
                        <div class="space-y-1">
                            <!-- 2. Pendapatan -->
                            <a href="{{ route('incomes.index') }}"
                               class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('incomes.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/50 border border-transparent' }}">
                                @if(request()->routeIs('incomes.*'))
                                    <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-emerald-400"></span>
                                @endif
                                <div class="w-7 h-7 rounded-lg {{ request()->routeIs('incomes.*') ? 'bg-emerald-500/15 text-emerald-400' : 'bg-slate-800/70 text-slate-400' }} flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <span>{{ __('Pendapatan') }}</span>
                            </a>

                            <!-- 3. Pengeluaran -->
                            <a href="{{ route('expenses.index') }}"
                               class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('expenses.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/50 border border-transparent' }}">
                                @if(request()->routeIs('expenses.*'))
                                    <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-emerald-400"></span>
                                @endif
                                <div class="w-7 h-7 rounded-lg {{ request()->routeIs('expenses.*') ? 'bg-emerald-500/15 text-emerald-400' : 'bg-slate-800/70 text-slate-400' }} flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                                <span>{{ __('Pengeluaran') }}</span>
                            </a>

                            <!-- 4. Saldo Aplikasi -->
                            <a href="{{ route('wallet.index') }}"
                               class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('wallet.*') || request()->routeIs('maxim-wallet.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/50 border border-transparent' }}">
                                @if(request()->routeIs('wallet.*') || request()->routeIs('maxim-wallet.*'))
                                    <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-emerald-400"></span>
                                @endif
                                <div class="w-7 h-7 rounded-lg {{ request()->routeIs('wallet.*') || request()->routeIs('maxim-wallet.*') ? 'bg-emerald-500/15 text-emerald-400' : 'bg-slate-800/70 text-slate-400' }} flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <span>{{ __('Saldo Aplikasi') }}</span>
                            </a>

                            <!-- 5. Money Allocation -->
                            <a href="{{ route('allocations.index') }}"
                               class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('allocations.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/50 border border-transparent' }}">
                                @if(request()->routeIs('allocations.*'))
                                    <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-emerald-400"></span>
                                @endif
                                <div class="w-7 h-7 rounded-lg {{ request()->routeIs('allocations.*') ? 'bg-emerald-500/15 text-emerald-400' : 'bg-slate-800/70 text-slate-400' }} flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                                    </svg>
                                </div>
                                <span>{{ __('Alokasi Uang') }}</span>
                            </a>
                        </div>
                    </div>

                    <!-- Group: Analisis & Sistem -->
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">{{ __('Analisis & Sistem') }}</p>
                        <div class="space-y-1">
                            <!-- 6. Laporan -->
                            <a href="{{ route('reports.index') }}"
                               class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('reports.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/50 border border-transparent' }}">
                                @if(request()->routeIs('reports.*'))
                                    <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-emerald-400"></span>
                                @endif
                                <div class="w-7 h-7 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-emerald-500/15 text-emerald-400' : 'bg-slate-800/70 text-slate-400' }} flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                                <span>{{ __('Laporan') }}</span>
                            </a>

                            <!-- 7. Pengaturan -->
                            <a href="{{ route('settings.index') }}"
                               class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('settings.*') || request()->routeIs('categories.*') || request()->routeIs('profile.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/50 border border-transparent' }}">
                                @if(request()->routeIs('settings.*') || request()->routeIs('categories.*') || request()->routeIs('profile.*'))
                                    <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-emerald-400"></span>
                                @endif
                                <div class="w-7 h-7 rounded-lg {{ request()->routeIs('settings.*') || request()->routeIs('categories.*') || request()->routeIs('profile.*') ? 'bg-emerald-500/15 text-emerald-400' : 'bg-slate-800/70 text-slate-400' }} flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <span>{{ __('Pengaturan') }}</span>
                            </a>
                        </div>
                    </div>

                    <!-- PWA Install Button (Sidebar) -->
                    <div id="pwaSidebarInstallBox" class="pt-1 hidden">
                        <button type="button" onclick="triggerPwaInstall()"
                                class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500/15 to-teal-500/10 border border-emerald-500/30 text-emerald-300 hover:text-white hover:bg-emerald-500/25 text-xs font-semibold transition group shadow-sm text-left">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                </div>
                                <span class="font-bold">{{ __('Install DriverCash') }}</span>
                            </div>
                            <span class="text-[9px] bg-emerald-500/25 text-emerald-300 px-1.5 py-0.5 rounded font-black tracking-wider">APP</span>
                        </button>
                    </div>
                </nav>

                <!-- User Profile & Logout Section -->
                <div class="p-3.5 border-t border-slate-800/70 bg-[#080D19]">
                    <div class="flex items-center justify-between gap-2 p-2 rounded-xl bg-slate-900/70 border border-slate-800/80">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 overflow-hidden group flex-1 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-400 text-slate-950 font-extrabold text-xs flex items-center justify-center shrink-0 shadow-sm">
                                {{ strtoupper(substr(Auth::user()->name ?? 'D', 0, 2)) }}
                            </div>
                            <div class="truncate">
                                <p class="text-xs font-bold text-white truncate group-hover:text-emerald-400 transition">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</p>
                            </div>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                            @csrf
                            <button type="submit" title="Keluar dari akun" class="p-2 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Content Layout -->
            <div class="flex-1 flex flex-col min-w-0 bg-[#070B14] relative">
                <!-- Subtle Top Ambient Glow -->
                <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-gradient-to-b from-emerald-500/[0.04] via-slate-900/0 to-transparent"></div>

                <!-- Top Navbar -->
                <header class="min-h-[72px] py-3 bg-[#070B14]/85 backdrop-blur-xl border-b border-slate-800/70 sticky top-0 z-30 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white hover:bg-slate-800 transition shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <div class="flex-1 min-w-0">
                            @isset($header)
                                {{ $header }}
                            @else
                                <h1 class="text-lg font-bold text-white tracking-tight">DriverCash</h1>
                            @endisset
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        @if(request()->routeIs('dashboard'))
                            <!-- Quick Actions (Dashboard Desktop) -->
                            <div class="hidden md:flex items-center gap-2">
                                <a href="{{ route('incomes.create') }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition shadow-sm shadow-emerald-500/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span>{{ __('Pendapatan') }}</span>
                                </a>
                                <a href="{{ route('expenses.create') }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-700/80 font-semibold text-xs transition">
                                    <svg class="w-3.5 h-3.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                                    </svg>
                                    <span>{{ __('Pengeluaran') }}</span>
                                </a>
                            </div>
                        @endif

                        <!-- PWA Install Button (Navbar) -->
                        <button id="pwaNavbarInstallBtn" type="button" onclick="triggerPwaInstall()"
                                class="hidden items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/30 text-emerald-400 font-bold text-xs transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Install App</span>
                        </button>

                        <!-- Date Pill -->
                        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900/90 border border-slate-800 text-xs text-slate-300 font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                        </div>
                    </div>
                </header>

                <!-- Flash Alert Messages -->
                @if (session('success'))
                    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-5 relative z-10">
                        <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 px-4 py-3 rounded-2xl text-sm shadow-sm" role="alert">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-5 relative z-10">
                        <div class="flex items-center gap-3 bg-rose-500/10 border border-rose-500/25 text-rose-400 px-4 py-3 rounded-2xl text-sm shadow-sm" role="alert">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                <!-- Page Content Body -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full relative z-10">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- PWA Mobile Bottom Floating Prompt -->
        <div id="pwaMobileBanner" class="fixed bottom-4 left-4 right-4 z-50 hidden sm:hidden">
            <div class="bg-[#111827]/95 border border-emerald-500/40 rounded-2xl p-3.5 shadow-2xl flex items-center justify-between gap-3 backdrop-blur-md">
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <img src="/icons/icon-192x192.png" alt="DriverCash" class="w-9 h-9 rounded-xl shrink-0 border border-slate-700">
                    <div class="truncate">
                        <p class="text-xs font-bold text-white truncate">{{ __('Install DriverCash') }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ __('Install App') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button" onclick="dismissPwaMobileBanner()" class="text-slate-400 p-1.5 hover:text-white text-base leading-none">
                        &times;
                    </button>
                    <button type="button" onclick="triggerPwaInstall()" class="px-3 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-xs transition shadow-sm">
                        Install
                    </button>
                </div>
            </div>
        </div>

        <!-- PWA Service Worker & Install Trigger Script -->
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js', { scope: '/' })
                        .catch((err) => {
                            console.error('Service Worker registration failed:', err);
                        });
                });
            }

            let deferredPwaPrompt = null;
            const isPwaStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

            function showPwaTriggers() {
                const sidebarBox = document.getElementById('pwaSidebarInstallBox');
                const navbarBtn = document.getElementById('pwaNavbarInstallBtn');
                const mobileBanner = document.getElementById('pwaMobileBanner');

                if (sidebarBox) sidebarBox.classList.remove('hidden');
                if (navbarBtn) {
                    navbarBtn.classList.remove('hidden');
                    navbarBtn.classList.add('inline-flex');
                }
                if (mobileBanner && !sessionStorage.getItem('drivercash_pwa_dismissed')) {
                    mobileBanner.classList.remove('hidden');
                }
            }

            function hidePwaTriggers() {
                const sidebarBox = document.getElementById('pwaSidebarInstallBox');
                const navbarBtn = document.getElementById('pwaNavbarInstallBtn');
                const mobileBanner = document.getElementById('pwaMobileBanner');

                if (sidebarBox) sidebarBox.classList.add('hidden');
                if (navbarBtn) {
                    navbarBtn.classList.add('hidden');
                    navbarBtn.classList.remove('inline-flex');
                }
                if (mobileBanner) mobileBanner.classList.add('hidden');
            }

            if (!isPwaStandalone) {
                window.addEventListener('beforeinstallprompt', (e) => {
                    e.preventDefault();
                    deferredPwaPrompt = e;
                    showPwaTriggers();
                });
            }

            async function triggerPwaInstall() {
                if (!deferredPwaPrompt) {
                    alert(@json(__('Install DriverCash') . ' — Chrome/Edge: Menu → Install App'));
                    return;
                }

                deferredPwaPrompt.prompt();
                const { outcome } = await deferredPwaPrompt.userChoice;
                if (outcome === 'accepted') {
                    hidePwaTriggers();
                }
                deferredPwaPrompt = null;
            }

            function dismissPwaMobileBanner() {
                const mobileBanner = document.getElementById('pwaMobileBanner');
                if (mobileBanner) mobileBanner.classList.add('hidden');
                sessionStorage.setItem('drivercash_pwa_dismissed', '1');
            }

            window.addEventListener('appinstalled', () => {
                hidePwaTriggers();
                deferredPwaPrompt = null;
            });
        </script>

        @stack('scripts')
    </body>
</html>
