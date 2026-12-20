<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('settings.index') }}" class="p-2 rounded-xl bg-slate-800/80 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ __('Pusat Bantuan') }}</h1>
                <p class="text-[11px] sm:text-xs text-slate-400">{{ __('Solusi cepat kendala akun, sinkronisasi saldo, dan penggunaan aplikasi') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach(__('support.help_cards') as $card)
                @php
                    $colorMap = [
                        'emerald' => 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400',
                        'blue' => 'bg-blue-500/10 border-blue-500/20 text-blue-400',
                        'amber' => 'bg-amber-500/10 border-amber-500/20 text-amber-400',
                        'rose' => 'bg-rose-500/10 border-rose-500/20 text-rose-400',
                    ];
                    $badgeClass = $colorMap[$card['color']] ?? $colorMap['emerald'];
                @endphp
                <div class="saas-card rounded-2xl p-5 sm:p-6">
                    <div class="w-10 h-10 rounded-xl border flex items-center justify-center mb-3 {{ $badgeClass }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-white">{{ $card['title'] }}</h2>
                    <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">{{ $card['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="saas-card rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-white">{{ __('support.help_more_title') }}</h3>
                <p class="text-xs text-slate-400 mt-0.5">{{ __('support.help_more_desc') }}</p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('settings.faq') }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-bold text-white transition">{{ __('support.help_open_faq') }}</a>
                <a href="{{ route('settings.tutorial') }}" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold transition">{{ __('support.help_view_tutorial') }}</a>
            </div>
        </div>

        <div>
            <a href="{{ route('settings.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-emerald-400 transition">
                &larr; {{ __('Kembali ke Pengaturan') }}
            </a>
        </div>
    </div>
</x-app-layout>
