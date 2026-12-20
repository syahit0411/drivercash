<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('settings.index') }}" class="p-2 rounded-xl bg-slate-800/80 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ __('FAQ') }}</h1>
                <p class="text-[11px] sm:text-xs text-slate-400">{{ __('Pertanyaan yang paling sering diajukan oleh pengguna DriverCash') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-3" x-data="{ openIndex: 0 }">
        @foreach(__('support.faq_items') as $idx => $item)
            <div class="saas-card rounded-2xl overflow-hidden">
                <button type="button"
                        @click="openIndex = openIndex === {{ $idx }} ? null : {{ $idx }}"
                        class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-800/30 transition">
                    <span class="text-sm font-bold text-white">{{ $item['q'] }}</span>
                    <svg class="w-4 h-4 text-emerald-400 transition-transform shrink-0"
                         :class="openIndex === {{ $idx }} ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="openIndex === {{ $idx }}" x-cloak class="px-5 pb-4 pt-1 text-xs text-slate-400 leading-relaxed border-t border-slate-800/70">
                    {{ $item['a'] }}
                </div>
            </div>
        @endforeach

        <div class="pt-3">
            <a href="{{ route('settings.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-emerald-400 transition">
                &larr; {{ __('Kembali ke Pengaturan') }}
            </a>
        </div>
    </div>
</x-app-layout>
