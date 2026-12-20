@php
    /** @var \App\Models\MaximWalletSetting $walletSetting */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExpenseCategory> $categories */
    /** @var string $currentLocale */
    /** @var array $languages */
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ __('Pengaturan DriverCash') }}</h1>
            <p class="text-[11px] sm:text-xs text-slate-400">{{ __('Kelola preferensi tampilan, bahasa, bantuan, informasi legal, dan akun Anda') }}</p>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-8">
        <!-- 1. PREFERENSI -->
        <section aria-label="{{ __('PREFERENSI') }}">
            <div class="flex items-center gap-3 mb-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ __('PREFERENSI') }}</h2>
                <div class="h-px flex-1 bg-slate-800/80"></div>
            </div>

            <div class="saas-card rounded-2xl divide-y divide-slate-800/80 overflow-hidden">
                <!-- Tampilan: Toggle Light / Dark Mode -->
                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                     x-data="{
                        theme: localStorage.getItem('drivercash_theme') || 'dark',
                        setTheme(mode) {
                            this.theme = mode;
                            if (typeof window.applyDriverCashTheme === 'function') {
                                window.applyDriverCashTheme(mode);
                            }
                        },
                        toggleTheme() {
                            this.setTheme(this.theme === 'dark' ? 'light' : 'dark');
                        }
                     }">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-white">{{ __('Tampilan') }}</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-500/15 text-emerald-400 border border-emerald-500/20"
                                      x-text="theme === 'light' ? 'Light Mode' : 'Dark Mode'"></span>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Geser ke kiri untuk Light Mode atau ke kanan untuk Dark Mode') }}</p>
                        </div>
                    </div>

                    <!-- Sliding Left/Right Toggle Switch (Left = Light, Right = Dark) -->
                    <div class="flex items-center justify-between sm:justify-end gap-2.5 bg-[#0F172A] border border-slate-800 rounded-xl p-2 shrink-0">
                        <button type="button"
                                @click="setTheme('light')"
                                class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-bold transition"
                                :class="theme === 'light' ? 'text-amber-400 bg-amber-500/10' : 'text-slate-400 hover:text-slate-200'">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span>Light</span>
                        </button>

                        <button type="button"
                                role="switch"
                                :aria-checked="theme === 'dark'"
                                aria-label="Toggle Light Mode atau Dark Mode"
                                @click="toggleTheme()"
                                class="relative inline-flex h-7 w-14 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                :class="theme === 'dark' ? 'bg-emerald-500' : 'bg-slate-300'">
                            <span class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow-md transition duration-200 ease-in-out"
                                  :class="theme === 'dark' ? 'translate-x-7' : 'translate-x-0'"></span>
                        </button>

                        <button type="button"
                                @click="setTheme('dark')"
                                class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-bold transition"
                                :class="theme === 'dark' ? 'text-emerald-400 bg-emerald-500/10' : 'text-slate-400 hover:text-slate-200'">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                            <span>Dark</span>
                        </button>
                    </div>
                </div>

                <!-- Bahasa -->
                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-white">{{ __('Bahasa') }}</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-blue-500/15 text-blue-400 border border-blue-500/20">
                                    {{ $languages[$currentLocale]['label'] ?? 'Indonesia' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Pilih bahasa utama yang diterapkan di seluruh aplikasi DriverCash') }}</p>
                        </div>
                    </div>

                    <form action="{{ route('settings.locale') }}" method="POST" class="shrink-0 w-full sm:w-auto">
                        @csrf
                        <div class="flex items-center gap-2">
                            <select name="locale"
                                    onchange="this.form.submit()"
                                    aria-label="{{ __('Bahasa') }}"
                                    class="w-full sm:w-52 bg-[#0F172A] border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-white focus:outline-none focus:border-emerald-500 cursor-pointer">
                                @foreach($languages as $code => $lang)
                                    <option value="{{ $code }}" {{ $currentLocale === $code ? 'selected' : '' }}>
                                        {{ $lang['label'] }} ({{ $lang['code'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- 2. BANTUAN DAN DUKUNGAN -->
        <section aria-label="{{ __('BANTUAN DAN DUKUNGAN') }}">
            <div class="flex items-center gap-3 mb-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ __('BANTUAN DAN DUKUNGAN') }}</h2>
                <div class="h-px flex-1 bg-slate-800/80"></div>
            </div>

            <div class="saas-card rounded-2xl divide-y divide-slate-800/80 overflow-hidden">
                <!-- Tutorial Penggunaan -->
                <a href="{{ route('settings.tutorial') }}" class="p-5 flex items-center justify-between gap-4 hover:bg-slate-800/35 transition group">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-white group-hover:text-emerald-400 transition">{{ __('Tutorial Penggunaan') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Panduan langkah demi langkah mencatat keuangan harian driver online') }}</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-emerald-400 group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <!-- Pusat Bantuan -->
                <a href="{{ route('settings.help-center') }}" class="p-5 flex items-center justify-between gap-4 hover:bg-slate-800/35 transition group">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-white group-hover:text-emerald-400 transition">{{ __('Pusat Bantuan') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Solusi cepat kendala akun, sinkronisasi saldo, dan penggunaan aplikasi') }}</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-emerald-400 group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <!-- FAQ -->
                <a href="{{ route('settings.faq') }}" class="p-5 flex items-center justify-between gap-4 hover:bg-slate-800/35 transition group">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-white group-hover:text-emerald-400 transition">{{ __('FAQ') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Pertanyaan yang paling sering diajukan oleh pengguna DriverCash') }}</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-emerald-400 group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </section>

        <!-- 3. INFORMASI DAN LEGAL -->
        <section aria-label="{{ __('INFORMASI DAN LEGAL') }}">
            <div class="flex items-center gap-3 mb-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ __('INFORMASI DAN LEGAL') }}</h2>
                <div class="h-px flex-1 bg-slate-800/80"></div>
            </div>

            <div class="saas-card rounded-2xl divide-y divide-slate-800/80 overflow-hidden">
                <!-- Syarat dan Ketentuan -->
                <a href="{{ route('settings.terms') }}" class="p-5 flex items-center justify-between gap-4 hover:bg-slate-800/35 transition group">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-slate-500/10 border border-slate-500/20 text-slate-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-white group-hover:text-emerald-400 transition">{{ __('Syarat dan Ketentuan') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Aturan penggunaan layanan dan hak pengguna aplikasi DriverCash') }}</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-emerald-400 group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <!-- Kebijakan Privasi -->
                <a href="{{ route('settings.privacy') }}" class="p-5 flex items-center justify-between gap-4 hover:bg-slate-800/35 transition group">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-white group-hover:text-emerald-400 transition">{{ __('Kebijakan Privasi') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Bagaimana kami melindungi data transaksi dan privasi akun Anda') }}</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-emerald-400 group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <!-- Tentang DriverCash -->
                <a href="{{ route('settings.about') }}" class="p-5 flex items-center justify-between gap-4 hover:bg-slate-800/35 transition group">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-teal-500/10 border border-teal-500/20 text-teal-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-white group-hover:text-emerald-400 transition">{{ __('Tentang DriverCash') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Visi platform keuangan universal untuk semua pengemudi transportasi online') }}</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-emerald-400 group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </section>

        <!-- 4. KEUANGAN & AKUN (Fitur Existing Tetap Terorganisir Rapi) -->
        <section aria-label="{{ __('KEUANGAN & AKUN') }}">
            <div class="flex items-center gap-3 mb-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ __('KEUANGAN & AKUN') }}</h2>
                <div class="h-px flex-1 bg-slate-800/80"></div>
            </div>

            <div class="space-y-4">
                <!-- Saldo Awal Aplikasi -->
                <div class="saas-card rounded-2xl p-5 sm:p-6">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-white">{{ __('modules.settings_extra.initial_balance_title') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('modules.settings_extra.initial_balance_sub') }}</p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>

                    <form action="{{ route('maxim-wallet.initial-balance') }}" method="POST" class="flex flex-col sm:flex-row sm:items-end gap-3 max-w-lg">
                        @csrf
                        <div class="flex-1">
                            <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">{{ __('modules.settings_extra.initial_balance_label') }}</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-400">Rp</span>
                                <input type="number" name="initial_balance" value="{{ old('initial_balance', $walletSetting->initial_balance ?? 0) }}"
                                       class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl pl-10 pr-4 py-2 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm"
                                       required min="0">
                            </div>
                        </div>
                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition shadow-sm shrink-0">
                            {{ __('modules.settings_extra.initial_balance_btn') }}
                        </button>
                    </form>
                </div>

                <!-- Kategori Pengeluaran Operasional -->
                <div class="saas-card rounded-2xl p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-white">{{ __('modules.settings_extra.categories_title') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('modules.settings_extra.categories_sub') }}</p>
                        </div>
                        <a href="{{ route('categories.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-bold text-emerald-400 transition shrink-0">
                            <span>{{ __('modules.settings_extra.add_category') }}</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                        @foreach ($categories as $cat)
                            <div class="p-3 rounded-xl bg-[#0F172A]/80 border border-slate-800 flex items-center justify-between">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $cat->color ?? '#10B981' }}"></span>
                                    <span class="text-xs font-bold text-white truncate">{{ $cat->name }}</span>
                                </div>
                                <a href="{{ route('categories.edit', $cat) }}" class="text-[11px] text-slate-400 hover:text-emerald-400 transition shrink-0 ml-2">
                                    {{ __('modules.edit') }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Profil & Keamanan Akun + Reset Riwayat -->
                <div class="saas-card rounded-2xl divide-y divide-slate-800/80 overflow-hidden">
                    <a href="{{ route('profile.edit') }}" class="p-5 flex items-center justify-between gap-4 hover:bg-slate-800/35 transition group">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-white group-hover:text-emerald-400 transition">{{ __('modules.settings_extra.profile_title') }}</h3>
                                <p class="text-xs text-slate-400 mt-0.5">{{ __('modules.settings_extra.profile_sub') }}</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-slate-500 group-hover:text-emerald-400 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-rose-950/10">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-rose-400">{{ __('modules.settings_extra.reset_title') }}</h3>
                                <p class="text-xs text-slate-400 mt-0.5">{{ __('modules.settings_extra.reset_sub') }}</p>
                            </div>
                        </div>
                        <form action="{{ route('settings.reset-history') }}" method="POST" onsubmit="return confirm('{{ __('modules.settings_extra.reset_confirm') }}');" class="shrink-0">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500 border border-rose-500/30 text-rose-400 hover:text-white text-xs font-bold transition">
                                {{ __('modules.settings_extra.reset_btn') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. LAINNYA -->
        <section aria-label="{{ __('LAINNYA') }}">
            <div class="flex items-center gap-3 mb-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ __('LAINNYA') }}</h2>
                <div class="h-px flex-1 bg-slate-800/80"></div>
            </div>

            <div class="saas-card rounded-2xl divide-y divide-slate-800/80 overflow-hidden">
                <!-- Beri Rating DriverCash -->
                <a href="{{ route('settings.rating') }}" class="p-5 flex items-center justify-between gap-4 hover:bg-slate-800/35 transition group">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-white group-hover:text-amber-400 transition">{{ __('Beri Rating DriverCash') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Bagikan penilaian dan masukan Anda untuk pengembangan aplikasi') }}</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-amber-400 group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <!-- Keluar dari Akun -->
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white">{{ __('Keluar dari Akun') }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ __('Akhiri sesi Anda saat ini dengan aman di perangkat ini') }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-bold text-xs transition shadow-sm">
                            {{ __('Keluar dari Akun') }}
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
