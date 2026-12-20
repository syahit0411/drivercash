@php
    /** @var array|null $savedRating */
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('settings.index') }}" class="p-2 rounded-xl bg-slate-800/80 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ __('Beri Rating DriverCash') }}</h1>
                <p class="text-[11px] sm:text-xs text-slate-400">{{ __('Bagikan penilaian dan masukan Anda untuk pengembangan aplikasi') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto space-y-6">
        <div class="saas-card rounded-2xl p-6 sm:p-8"
             x-data="{ stars: {{ old('stars', $savedRating['stars'] ?? 5) }}, hoverStars: 0 }">
            <form action="{{ route('settings.rating.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="stars" :value="stars">

                <div class="text-center">
                    <h2 class="text-base font-bold text-white">{{ __('support.rating_question') }}</h2>
                    <p class="text-xs text-slate-400 mt-1">{{ __('support.rating_subtitle') }}</p>

                    <div class="flex items-center justify-center gap-2 mt-5">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button"
                                    @click="stars = {{ $i }}"
                                    @mouseenter="hoverStars = {{ $i }}"
                                    @mouseleave="hoverStars = 0"
                                    aria-label="{{ $i }}"
                                    class="p-1.5 rounded-xl transition transform hover:scale-110">
                                <svg class="w-9 h-9 transition-colors"
                                     :class="(hoverStars || stars) >= {{ $i }} ? 'text-amber-400 fill-amber-400' : 'text-slate-600'"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" fill="none">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </button>
                        @endfor
                    </div>
                    <p class="text-xs font-bold text-amber-400 mt-2">
                        {{ __('support.rating_selected') }} <span x-text="stars"></span> / 5 {{ __('support.rating_stars_unit') }}
                    </p>
                </div>

                <div>
                    <label for="feedback" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">{{ __('support.rating_feedback_label') }}</label>
                    <textarea id="feedback" name="feedback" rows="4"
                              placeholder="{{ __('support.rating_feedback_placeholder') }}"
                              class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">{{ old('feedback', $savedRating['feedback'] ?? '') }}</textarea>
                    <x-input-error :messages="$errors->get('feedback')" class="mt-1" />
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20">
                    {{ __('support.rating_submit') }}
                </button>
            </form>
        </div>

        <div>
            <a href="{{ route('settings.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-emerald-400 transition">
                &larr; {{ __('Kembali ke Pengaturan') }}
            </a>
        </div>
    </div>
</x-app-layout>
