<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('settings.index') }}" class="p-2 rounded-xl bg-slate-800/80 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ __('Tutorial Penggunaan') }}</h1>
                <p class="text-[11px] sm:text-xs text-slate-400">{{ __('Panduan langkah demi langkah mencatat keuangan harian driver online') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-4">
        @foreach(__('support.tutorial_steps') as $step)
            <div class="saas-card rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-500/25 text-emerald-400 font-extrabold text-sm flex items-center justify-center shrink-0">
                        {{ $step['num'] }}
                    </div>
                    <div>
                        <h2 class="text-sm sm:text-base font-bold text-white">{{ $step['title'] }}</h2>
                        <p class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                </div>
                <a href="{{ route($step['route']) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-bold text-emerald-400 transition shrink-0 text-center">
                    {{ $step['cta'] }} &rarr;
                </a>
            </div>
        @endforeach

        <div class="pt-2">
            <a href="{{ route('settings.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-emerald-400 transition">
                &larr; {{ __('Kembali ke Pengaturan') }}
            </a>
        </div>
    </div>
</x-app-layout>
