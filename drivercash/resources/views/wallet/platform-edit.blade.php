<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('wallet.platforms') }}" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Edit Platform</h1>
                <p class="text-xs text-slate-400">Perbarui pengaturan platform {{ $platform->name }}</p>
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

            <form method="POST" action="{{ route('wallet.platforms.update', $platform) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Platform</label>
                    <input type="text" name="name" value="{{ old('name', $platform->name) }}"
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-emerald-500 text-sm"
                           required>
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Warna</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="color" value="{{ old('color', $platform->color) }}"
                               class="w-10 h-10 rounded-lg border border-slate-700 bg-transparent cursor-pointer">
                        <span class="text-xs text-slate-400">Warna identitas platform</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Sistem Saldo</label>
                    <div class="flex gap-3">
                        <label class="flex-1 flex items-center gap-2 p-3 rounded-xl border border-slate-700/80 cursor-pointer hover:border-emerald-500/50 transition has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-500/5">
                            <input type="radio" name="has_wallet" value="1"
                                   {{ old('has_wallet', $platform->has_wallet ? '1' : '0') == '1' ? 'checked' : '' }}
                                   class="text-emerald-500">
                            <div>
                                <p class="text-xs font-bold text-white">Ada Wallet</p>
                                <p class="text-[11px] text-slate-400">Platform punya sistem saldo</p>
                            </div>
                        </label>
                        <label class="flex-1 flex items-center gap-2 p-3 rounded-xl border border-slate-700/80 cursor-pointer hover:border-emerald-500/50 transition has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-500/5">
                            <input type="radio" name="has_wallet" value="0"
                                   {{ old('has_wallet', $platform->has_wallet ? '1' : '0') == '0' ? 'checked' : '' }}
                                   class="text-emerald-500">
                            <div>
                                <p class="text-xs font-bold text-white">Tanpa Wallet</p>
                                <p class="text-[11px] text-slate-400">Langsung tunai/transfer</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Saldo Awal (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                        <input type="number" name="initial_balance" min="0" value="{{ old('initial_balance', $platform->initial_balance) }}"
                               class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl pl-12 pr-4 py-2.5 text-white font-bold focus:outline-none focus:border-emerald-500 text-sm">
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">Hati-hati: mengubah saldo awal akan mengubah total saldo yang dihitung</p>
                    <x-input-error :messages="$errors->get('initial_balance')" class="mt-1.5" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Status</label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $platform->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-emerald-500">
                        <span class="text-sm text-slate-300">Platform aktif</span>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <a href="{{ route('wallet.platforms') }}"
                       class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-sm transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
