<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('expenses.index') }}" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">{{ __('modules.expenses.create_title') }}</h1>
                <p class="text-xs text-slate-400">{{ __('modules.expenses.create_sub') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-6 sm:p-8 shadow-sm">
            <form method="POST" action="{{ route('expenses.store') }}" class="space-y-5"
                  x-data="{ payMethod: '{{ old('payment_method', 'cash') }}' }">
                @csrf

                <!-- Tanggal Pengeluaran -->
                <div>
                    <label for="date" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">{{ __('modules.date') }}</label>
                    <input id="date" type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-rose-500 text-sm">
                    <x-input-error :messages="$errors->get('date')" class="mt-1.5" />
                </div>

                <!-- Kategori Pengeluaran -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="expense_category_id" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider">{{ __('modules.expenses.category') }}</label>
                        <a href="{{ route('categories.create') }}" class="text-xs text-emerald-400 hover:underline">{{ __('modules.settings_extra.add_category') }}</a>
                    </div>
                    <select id="expense_category_id" name="expense_category_id" required
                            class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-rose-500 text-sm">
                        <option value="">{{ __('modules.expenses.select_category') }}...</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('expense_category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('expense_category_id')" class="mt-1.5" />
                </div>

                <!-- Nominal Pengeluaran -->
                <div>
                    <label for="amount" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">{{ __('modules.amount_rp') }}</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                        <input id="amount" type="number" name="amount" value="{{ old('amount') }}" required min="1" placeholder="Contoh: 25000"
                               class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl pl-12 pr-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-rose-500 text-sm">
                    </div>
                    <x-input-error :messages="$errors->get('amount')" class="mt-1.5" />
                </div>

                <!-- Metode Pembayaran -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">{{ __('modules.expenses.payment_method_full') }}</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-700/80 bg-[#0F172A] cursor-pointer hover:border-slate-600 transition">
                            <input type="radio" name="payment_method" value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }} class="text-emerald-500 focus:ring-emerald-500/20">
                            <div>
                                <span class="text-xs font-bold text-white block">{{ __('modules.expenses.cash') }}</span>
                                <span class="text-[10px] text-slate-400">{{ __('modules.expenses.cash_sub') }}</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-700/80 bg-[#0F172A] cursor-pointer hover:border-slate-600 transition">
                            <input type="radio" name="payment_method" value="saldo_maxim" x-model="payMethod" {{ old('payment_method') === 'saldo_maxim' ? 'checked' : '' }} class="text-blue-500 focus:ring-blue-500/20">
                            <div>
                                <span class="text-xs font-bold text-white block">{{ __('modules.expenses.app_balance') }}</span>
                                <span class="text-[10px] text-blue-400">{{ __('modules.expenses.app_balance_sub') }}</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-700/80 bg-[#0F172A] cursor-pointer hover:border-slate-600 transition">
                            <input type="radio" name="payment_method" value="bank" {{ old('payment_method') === 'bank' ? 'checked' : '' }} class="text-purple-500 focus:ring-purple-500/20">
                            <div>
                                <span class="text-xs font-bold text-white block">{{ __('modules.expenses.bank') }}</span>
                                <span class="text-[10px] text-slate-400">{{ __('modules.expenses.bank_sub') }}</span>
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('payment_method')" class="mt-1.5" />
                    <p class="text-[11px] text-slate-400 mt-1.5">
                        <span class="text-emerald-400 font-medium">{{ __('modules.expenses.app_balance_note_title') }}</span> {{ __('modules.expenses.app_balance_note_desc') }}
                    </p>
                </div>

                <!-- Pilih Platform (hanya tampil jika Saldo Aplikasi dipilih) -->
                <div x-show="payMethod === 'saldo_maxim'" x-cloak>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Platform Saldo</label>
                    <select name="platform_id"
                            class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-blue-500 text-sm">
                        <option value="">Pilih platform...</option>
                        @foreach (auth()->user()->driverPlatforms()->where('has_wallet', true)->where('is_active', true)->orderBy('name')->get() as $p)
                            <option value="{{ $p->id }}" {{ old('platform_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1">Saldo platform ini akan dikurangi otomatis.</p>
                </div>

                <!-- Catatan -->
                <div>
                    <label for="notes" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">{{ __('modules.notes_optional') }}</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="{{ __('modules.expenses.notes_placeholder') }}"
                              class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-rose-500 text-sm">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-1.5" />
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <a href="{{ route('expenses.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-sm transition">
                        {{ __('modules.cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-bold text-sm transition shadow-lg shadow-rose-500/20">
                        {{ __('modules.expenses.save_btn') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
