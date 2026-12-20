<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('incomes.index') }}" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">{{ __('modules.incomes.create_title') }}</h1>
                <p class="text-xs text-slate-400">{{ __('modules.incomes.create_sub') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-6 sm:p-8 shadow-sm">
            <form method="POST" action="{{ route('incomes.store') }}" class="space-y-5">
                @csrf

                <!-- Tanggal Rekap -->
                <div>
                    <label for="date" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">{{ __('modules.incomes.date_label') }}</label>
                    <input id="date" type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-emerald-500 text-sm">
                    <x-input-error :messages="$errors->get('date')" class="mt-1.5" />
                    <p class="text-[11px] text-slate-400 mt-1">{{ __('modules.incomes.date_hint') }}</p>
                </div>

                <!-- Total Pendapatan -->
                <div>
                    <label for="total_income" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">{{ __('modules.incomes.income_label') }}</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                        <input id="total_income" type="number" name="total_income" value="{{ old('total_income') }}" required min="0" placeholder="150000"
                               class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl pl-12 pr-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm">
                    </div>
                    <x-input-error :messages="$errors->get('total_income')" class="mt-1.5" />
                </div>

                <!-- Jumlah Order Selesai -->
                <div>
                    <label for="total_orders" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">{{ __('modules.incomes.orders_label') }}</label>
                    <input id="total_orders" type="number" name="total_orders" value="{{ old('total_orders', 0) }}" required min="0" placeholder="12"
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm">
                    <x-input-error :messages="$errors->get('total_orders')" class="mt-1.5" />
                </div>

                <!-- Catatan Harian -->
                <div>
                    <label for="notes" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">{{ __('modules.notes_optional') }}</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="{{ __('modules.incomes.notes_placeholder') }}"
                              class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-1.5" />
                </div>

                <!-- Opsi Akumulasi Jika Tanggal Sama -->
                <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800">
                    <span class="text-xs font-bold text-slate-300 block mb-1">{{ __('modules.incomes.add_mode_title') }}</span>
                    <p class="text-[11px] text-slate-400 mb-2">{{ __('modules.incomes.add_mode_desc') }}</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2">
                        <label class="flex items-center gap-2 cursor-pointer p-2.5 rounded-lg border border-slate-700/60 bg-[#0F172A]">
                            <input type="radio" name="mode" value="accumulate" checked class="text-emerald-500 focus:ring-emerald-500/20">
                            <span class="text-xs text-white">{{ __('modules.incomes.add_mode_check') }}</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer p-2.5 rounded-lg border border-slate-700/60 bg-[#0F172A]">
                            <input type="radio" name="mode" value="replace" class="text-emerald-500 focus:ring-emerald-500/20">
                            <span class="text-xs text-white">{{ __('modules.save') }}</span>
                        </label>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <a href="{{ route('incomes.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-sm transition">
                        {{ __('modules.cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20">
                        {{ __('modules.incomes.save_btn') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
