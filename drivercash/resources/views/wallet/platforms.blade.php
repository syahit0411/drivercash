<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('wallet.index') }}" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-white tracking-tight">Kelola Platform</h1>
                    <p class="text-xs text-slate-400">Tambah, edit, dan atur platform transportasi online Anda</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6"
         x-data="{ addOpen: {{ $errors->any() ? 'true' : 'false' }} }">

        <!-- PLATFORM CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($platforms as $platform)
                <div class="saas-card rounded-2xl p-5 relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full opacity-20 blur-xl pointer-events-none"
                         style="background-color: {{ $platform->color }}"></div>
                    <div class="flex items-center justify-between mb-4 relative">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-extrabold text-sm text-white"
                                 style="background-color: {{ $platform->color }}20; border: 1px solid {{ $platform->color }}40;">
                                <span style="color: {{ $platform->color }}">{{ substr($platform->name, 0, 2) }}</span>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-white">{{ $platform->name }}</h3>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    @if ($platform->is_active)
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        <span class="text-[11px] text-emerald-400">Aktif</span>
                                    @else
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                        <span class="text-[11px] text-slate-400">Nonaktif</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs mb-4">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Sistem Saldo</span>
                            <span class="{{ $platform->has_wallet ? 'text-emerald-400' : 'text-slate-400' }} font-semibold">
                                {{ $platform->has_wallet ? 'Aktif' : 'Tidak ada' }}
                            </span>
                        </div>
                        @if ($platform->has_wallet)
                            <div class="flex justify-between">
                                <span class="text-slate-400">Saldo Awal</span>
                                <span class="text-white font-semibold">Rp {{ number_format($platform->initial_balance, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 pt-3 border-t border-slate-800/60">
                        <a href="{{ route('wallet.platforms.edit', $platform) }}"
                           class="flex-1 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold text-center transition">
                            Edit
                        </a>
                        @if ($platform->is_active)
                            <form action="{{ route('wallet.platforms.destroy', $platform) }}" method="POST"
                                  onsubmit="return confirm('Nonaktifkan platform {{ $platform->name }}? Data historis tetap tersimpan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="py-1.5 px-3 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs font-semibold transition">
                                    Nonaktifkan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- ADD PLATFORM CARD -->
            <div @click="addOpen = true"
                 class="saas-card rounded-2xl p-5 border-dashed border-slate-700 cursor-pointer hover:border-slate-600 hover:bg-slate-800/30 transition flex flex-col items-center justify-center gap-3 min-h-[160px]">
                <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div class="text-center">
                    <p class="text-sm font-bold text-slate-300">Tambah Platform Baru</p>
                    <p class="text-xs text-slate-500 mt-0.5">Grab, Gojek, ShopeeFood, dll.</p>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH PLATFORM -->
        <div x-show="addOpen" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div @click.away="addOpen = false"
                 class="w-full max-w-md rounded-2xl bg-[#111827] border border-slate-700/80 shadow-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-white">Tambah Platform Baru</h3>
                    <button type="button" @click="addOpen = false"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('wallet.platforms.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf

                    @if ($errors->any())
                        <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Nama Platform</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Grab, GoJek..."
                               class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500"
                               required>
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Warna</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="color" value="{{ old('color', '#10B981') }}"
                                   class="w-10 h-10 rounded-lg border border-slate-700 bg-transparent cursor-pointer">
                            <span class="text-xs text-slate-400">Pilih warna identitas platform</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Sistem Saldo</label>
                        <div class="flex gap-3">
                            <label class="flex-1 flex items-center gap-2 p-3 rounded-xl border border-slate-700/80 cursor-pointer hover:border-emerald-500/50 transition has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-500/5">
                                <input type="radio" name="has_wallet" value="1"
                                       {{ old('has_wallet', '1') == '1' ? 'checked' : '' }} class="text-emerald-500">
                                <div>
                                    <p class="text-xs font-bold text-white">Ada Wallet</p>
                                    <p class="text-[11px] text-slate-400">Platform punya sistem saldo</p>
                                </div>
                            </label>
                            <label class="flex-1 flex items-center gap-2 p-3 rounded-xl border border-slate-700/80 cursor-pointer hover:border-emerald-500/50 transition has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-500/5">
                                <input type="radio" name="has_wallet" value="0"
                                       {{ old('has_wallet') == '0' ? 'checked' : '' }} class="text-emerald-500">
                                <div>
                                    <p class="text-xs font-bold text-white">Tanpa Wallet</p>
                                    <p class="text-[11px] text-slate-400">Langsung tunai/transfer</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Saldo Awal (Rp)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                            <input type="number" name="initial_balance" min="0" value="{{ old('initial_balance', 0) }}"
                                   class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl pl-11 pr-4 py-2.5 text-sm text-white font-bold focus:outline-none focus:border-emerald-500">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Saldo yang sudah ada sebelum menggunakan aplikasi ini</p>
                    </div>

                    <div class="pt-2 flex gap-2.5">
                        <button type="button" @click="addOpen = false"
                                class="flex-1 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition">
                            Tambah Platform
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
