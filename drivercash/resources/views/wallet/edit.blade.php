<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('wallet.index') }}" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Edit Transaksi Saldo</h1>
                <p class="text-xs text-slate-400">Perbarui transaksi tanggal {{ $transaction->date->translatedFormat('d M Y') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-md mx-auto">
        <div class="saas-card rounded-2xl p-6">
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('wallet.update', $transaction) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Platform</label>
                    <select name="platform_id"
                            class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-emerald-500 text-sm"
                            required>
                        @foreach ($platforms as $p)
                            <option value="{{ $p->id }}"
                                    {{ old('platform_id', $transaction->platform_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('platform_id')" class="mt-1.5" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Jenis Transaksi</label>
                    <select name="type"
                            class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-emerald-500 text-sm"
                            required>
                        <option value="topup" {{ old('type', $transaction->type) === 'topup' ? 'selected' : '' }}>Isi Saldo</option>
                        <option value="expense" {{ old('type', $transaction->type) === 'expense' ? 'selected' : '' }}>Pemakaian</option>
                        <option value="refund" {{ old('type', $transaction->type) === 'refund' ? 'selected' : '' }}>Pengembalian Dana</option>
                        <option value="adjustment" {{ old('type', $transaction->type) === 'adjustment' ? 'selected' : '' }}>Koreksi Saldo</option>
                    </select>
                    <x-input-error :messages="$errors->get('type')" class="mt-1.5" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Tanggal</label>
                    <input type="date" name="date" value="{{ old('date', $transaction->date->format('Y-m-d')) }}"
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-emerald-500 text-sm"
                           required>
                    <x-input-error :messages="$errors->get('date')" class="mt-1.5" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nominal (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                        <input type="number" name="amount" min="1" value="{{ old('amount', $transaction->amount) }}"
                               class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl pl-12 pr-4 py-2.5 text-white font-bold focus:outline-none focus:border-emerald-500 text-sm"
                               required>
                    </div>
                    <x-input-error :messages="$errors->get('amount')" class="mt-1.5" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Catatan (Opsional)</label>
                    <input type="text" name="notes" value="{{ old('notes', $transaction->notes) }}"
                           placeholder="Keterangan transaksi..."
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm">
                    <x-input-error :messages="$errors->get('notes')" class="mt-1.5" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <a href="{{ route('wallet.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-sm transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20">
                        Perbarui Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
