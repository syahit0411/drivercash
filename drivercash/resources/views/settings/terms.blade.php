<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('settings.index') }}" class="p-2 rounded-xl bg-slate-800/80 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ __('Syarat dan Ketentuan') }}</h1>
                <p class="text-[11px] sm:text-xs text-slate-400">{{ __('Aturan penggunaan layanan dan hak pengguna aplikasi DriverCash') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="saas-card rounded-2xl p-6 sm:p-8 space-y-5 text-xs sm:text-sm text-slate-300 leading-relaxed">
            @foreach(__('support.terms_sections') as $section)
                <div>
                    <h2 class="text-sm font-bold text-white mb-1.5">{{ $section['title'] }}</h2>
                    <p class="text-slate-400">{{ $section['body'] }}</p>
                </div>
            @endforeach
        </div>

        <div>
            <a href="{{ route('settings.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-emerald-400 transition">
                &larr; {{ __('Kembali ke Pengaturan') }}
            </a>
        </div>
    </div>
</x-app-layout>
