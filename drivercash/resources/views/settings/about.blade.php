<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('settings.index') }}" class="p-2 rounded-xl bg-slate-800/80 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ __('Tentang DriverCash') }}</h1>
                <p class="text-[11px] sm:text-xs text-slate-400">{{ __('Visi platform keuangan universal untuk semua pengemudi transportasi online') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="saas-card rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center gap-6">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-400 via-emerald-500 to-teal-600 flex items-center justify-center text-slate-950 font-black text-2xl shadow-lg shadow-emerald-500/20 shrink-0">
                DC
            </div>
            <div>
                <h2 class="text-xl font-extrabold text-white">Driver<span class="text-emerald-400">Cash</span></h2>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-400 mt-0.5">ONLINE DRIVER FINANCE</p>
                <p class="text-xs sm:text-sm text-slate-400 mt-2 leading-relaxed">
                    {{ __('support.about_description') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="saas-card rounded-2xl p-5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">{{ __('support.about_version_label') }}</span>
                <span class="text-lg font-extrabold text-white mt-1 block">{{ __('support.about_version_value') }}</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">{{ __('support.about_lang_label') }}</span>
                <span class="text-lg font-extrabold text-emerald-400 mt-1 block">{{ __('support.about_lang_value') }}</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">{{ __('support.about_theme_label') }}</span>
                <span class="text-lg font-extrabold text-amber-400 mt-1 block">{{ __('support.about_theme_value') }}</span>
            </div>
        </div>

        <div>
            <a href="{{ route('settings.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-emerald-400 transition">
                &larr; {{ __('Kembali ke Pengaturan') }}
            </a>
        </div>
    </div>
</x-app-layout>
