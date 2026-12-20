@php
    /** @var \Illuminate\Database\Eloquent\Collection<\App\Models\DriverPlatform> $platforms */
    /** @var array $platformBalances */
    /** @var int $totalBalance */
    /** @var \Illuminate\Pagination\LengthAwarePaginator $transactions */
    /** @var string|null $selectedPlatformId */
    /** @var string|null $startDate */
    /** @var string|null $endDate */

    $typeMeta = [
        'topup' => ['label' => 'Isi Saldo', 'sign' => '+', 'is_plus' => true, 'desc' => 'Penambahan dana'],
        'expense' => ['label' => 'Pemakaian', 'sign' => '-', 'is_plus' => false, 'desc' => 'Penggunaan saldo'],
        'refund' => ['label' => 'Pengembalian', 'sign' => '+', 'is_plus' => true, 'desc' => 'Dana dikembalikan'],
        'adjustment' => ['label' => 'Koreksi', 'sign' => '-', 'is_plus' => false, 'desc' => 'Penyesuaian saldo'],
        'initial' => ['label' => 'Saldo Awal', 'sign' => '+', 'is_plus' => true, 'desc' => 'Saldo awal platform'],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">Saldo Aplikasi</h1>
                <p class="text-[11px] sm:text-xs text-slate-400">Kelola saldo dompet semua platform transportasi online Anda</p>
            </div>
            <a href="{{ route('wallet.platforms') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 font-semibold text-xs transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Kelola Platform</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6"
         x-data="{
            modalOpen: {{ $errors->any() ? 'true' : 'false' }},
            moreOpen: false,
            txType: '{{ old('type', 'topup') }}',
            selectedPlatformIdModal: '{{ old('platform_id', $selectedPlatformId ?? ($platforms->first()?->id ?? '')) }}',
            meta: {
                topup: { title: 'Isi Saldo', subtitle: 'Tambahkan dana ke saldo platform', badge: 'MASUK', isPlus: true },
                expense: { title: 'Pemakaian Saldo', subtitle: 'Gunakan saldo untuk pembayaran', badge: 'KELUAR', isPlus: false },
                refund: { title: 'Pengembalian Dana', subtitle: 'Dana dikembalikan ke saldo', badge: 'MASUK', isPlus: true },
                adjustment: { title: 'Koreksi Saldo', subtitle: 'Sesuaikan saldo yang tidak akurat', badge: 'KOREKSI', isPlus: false }
            },
            openModal(type, platformId) {
                this.txType = type;
                if (platformId) this.selectedPlatformIdModal = platformId;
                this.moreOpen = false;
                this.modalOpen = true;
            }
         }"
         @keydown.escape.window="modalOpen = false; moreOpen = false">

        <!-- PLATFORM BALANCE CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ min(count($platformBalances), 4) }} gap-4">
            @foreach ($platformBalances as $pb)
                @php
                    $platform = $pb['platform'];
                    $balance = $pb['balance'];
                @endphp
                <div class="saas-card rounded-2xl p-5 relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full opacity-20 blur-2xl pointer-events-none" style="background-color: {{ $platform->color }}"></div>
                    <div class="flex items-center justify-between mb-3 relative">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full" style="background-color: {{ $platform->color }}"></span>
                            <span class="text-sm font-bold text-white">{{ $platform->name }}</span>
                        </div>
                        @if ($platform->has_wallet)
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Wallet</span>
                        @else
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-700 text-slate-400">Tunai</span>
                        @endif
                    </div>
                    @if ($platform->has_wallet)
                        <div class="text-2xl font-extrabold {{ $balance >= 0 ? 'text-white' : 'text-rose-400' }} tabular-nums-currency relative">
                            Rp {{ number_format($balance, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] text-slate-400 mt-1">Saldo awal: Rp {{ number_format($platform->initial_balance, 0, ',', '.') }}</div>
                        <div class="flex gap-2 mt-4">
                            <button type="button" @click="openModal('topup', '{{ $platform->id }}')"
                                    class="flex-1 py-1.5 rounded-lg bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-400 text-xs font-bold transition">+ Isi</button>
                            <button type="button" @click="openModal('expense', '{{ $platform->id }}')"
                                    class="flex-1 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 text-rose-400 text-xs font-bold transition">- Pakai</button>
                        </div>
                    @else
                        <div class="text-sm text-slate-400 mt-2">Platform ini tidak menggunakan sistem saldo.</div>
                        <div class="mt-4">
                            <a href="{{ route('wallet.platforms.edit', $platform) }}"
                               class="text-xs text-amber-400 hover:text-amber-300 transition">Aktifkan wallet →</a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- TOTAL SALDO + AKSI UTAMA -->
        <div class="saas-card rounded-2xl p-6 sm:p-8 relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative">
                <div>
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[11px] font-bold uppercase tracking-wider mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        <span>Total Saldo Semua Platform</span>
                    </div>
                    <div class="text-4xl sm:text-5xl font-extrabold {{ $totalBalance >= 0 ? 'text-white' : 'text-rose-400' }} tabular-nums-currency tracking-tight">
                        Rp {{ number_format($totalBalance, 0, ',', '.') }}
                    </div>
                    <p class="text-xs text-slate-400 mt-2">{{ $platforms->where('has_wallet', true)->count() }} platform aktif menggunakan wallet</p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0" @click.away="moreOpen = false">
                    <button type="button" @click="openModal('topup', '')"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Isi Saldo</span>
                    </button>

                    <button type="button" @click="openModal('expense', '')"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 text-rose-300 hover:text-white font-bold text-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                        </svg>
                        <span>Pemakaian</span>
                    </button>

                    <div class="relative">
                        <button type="button" @click="moreOpen = !moreOpen"
                                class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700/80 text-slate-200 font-semibold text-sm transition">
                            <span>Lainnya</span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform" :class="moreOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="moreOpen" x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 mt-2 w-56 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-2xl p-2 z-30">
                            <button type="button" @click="openModal('refund', '')"
                                    class="w-full text-left px-3 py-2.5 rounded-xl hover:bg-slate-800/80 transition flex items-start gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-emerald-500/15 text-emerald-400 font-bold text-xs flex items-center justify-center shrink-0">+</span>
                                <div>
                                    <p class="text-xs font-bold text-white">Pengembalian Dana</p>
                                    <p class="text-[11px] text-slate-400">Dana refund masuk kembali</p>
                                </div>
                            </button>
                            <button type="button" @click="openModal('adjustment', '')"
                                    class="w-full text-left px-3 py-2.5 rounded-xl hover:bg-slate-800/80 transition flex items-start gap-2.5 mt-1">
                                <span class="w-6 h-6 rounded-lg bg-amber-500/15 text-amber-400 font-bold text-xs flex items-center justify-center shrink-0">±</span>
                                <div>
                                    <p class="text-xs font-bold text-white">Koreksi Saldo</p>
                                    <p class="text-[11px] text-slate-400">Penyesuaian saldo tidak akurat</p>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FILTER RIWAYAT -->
        <div class="saas-card rounded-2xl p-5">
            <form method="GET" action="{{ route('wallet.index') }}" class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Platform</label>
                    <select name="platform_id"
                            class="bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                        <option value="">Semua Platform</option>
                        @foreach ($platforms as $p)
                            <option value="{{ $p->id }}" {{ $selectedPlatformId == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                           class="bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                           class="bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="py-2 px-5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-xs transition">Filter</button>
                    <a href="{{ route('wallet.index') }}" class="py-2 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs transition">Reset</a>
                </div>
            </form>
        </div>

        <!-- TABEL RIWAYAT TRANSAKSI -->
        <div class="saas-card rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-800/80">
                <h2 class="text-sm sm:text-base font-bold text-white">Riwayat Transaksi Saldo</h2>
                <p class="text-[11px] text-slate-400 mt-0.5">Semua perubahan saldo tercatat di sini</p>
            </div>

            @if ($transactions->isEmpty())
                <div class="py-12 px-6 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800/80 text-slate-400 mx-auto flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-white mb-1">Belum ada transaksi saldo</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto mb-5">Mulai dengan mengisi saldo platform pertama Anda.</p>
                    <button type="button" @click="openModal('topup', '')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition">
                        + Isi Saldo Pertama
                    </button>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-[11px] text-slate-400 uppercase tracking-wider bg-slate-900/50 border-b border-slate-800/80">
                            <tr>
                                <th class="py-3.5 px-4">Tanggal</th>
                                <th class="py-3.5 px-4">Platform</th>
                                <th class="py-3.5 px-4">Jenis</th>
                                <th class="py-3.5 px-4">Nominal</th>
                                <th class="py-3.5 px-4">Catatan</th>
                                <th class="py-3.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @foreach ($transactions as $tx)
                                @php
                                    $info = $typeMeta[$tx->type] ?? [
                                        'label' => ucfirst($tx->type),
                                        'sign' => $tx->isIncoming() ? '+' : '-',
                                        'is_plus' => $tx->isIncoming(),
                                        'desc' => '',
                                    ];
                                @endphp
                                <tr class="hover:bg-slate-900/40 transition">
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="text-white font-semibold text-sm">{{ $tx->date->translatedFormat('d M Y') }}</span>
                                        <span class="text-[11px] text-slate-500 block">{{ $tx->date->translatedFormat('l') }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        @if ($tx->platform)
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $tx->platform->color }}"></span>
                                                <span class="text-xs font-medium text-slate-200">{{ $tx->platform->name }}</span>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-500">—</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-2">
                                            <span class="w-6 h-6 rounded-lg font-extrabold text-xs flex items-center justify-center shrink-0 {{ $info['is_plus'] ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/15 text-rose-400 border border-rose-500/20' }}">
                                                {{ $info['sign'] }}
                                            </span>
                                            <span class="text-xs font-bold text-white">{{ $info['label'] }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-extrabold tabular-nums-currency whitespace-nowrap {{ $info['is_plus'] ? 'text-emerald-400' : 'text-rose-400' }}">
                                        {{ $info['sign'] }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-4 text-slate-400 text-xs max-w-[200px] truncate">
                                        {{ $tx->notes ?? '-' }}
                                    </td>
                                    <td class="py-4 px-4 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-2">
                                            @unless($tx->expense)
                                                <a href="{{ route('wallet.edit', $tx) }}"
                                                   class="px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-700 transition">
                                                    Edit
                                                </a>
                                            @endunless
                                            <form action="{{ route('wallet.destroy', $tx) }}" method="POST"
                                                  onsubmit="return confirm('Hapus transaksi ini? Saldo akan diperbarui otomatis.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold text-rose-400 hover:text-white hover:bg-rose-500/20 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($transactions->hasPages())
                    <div class="px-6 py-4 border-t border-slate-800/80">
                        {{ $transactions->links() }}
                    </div>
                @endif
            @endif
        </div>

        <!-- MODAL TAMBAH TRANSAKSI -->
        <div x-show="modalOpen" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div @click.away="modalOpen = false"
                 class="w-full max-w-md rounded-2xl bg-[#111827] border border-slate-700/80 shadow-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-800 flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider mb-1.5"
                              :class="meta[txType]?.isPlus ? 'bg-emerald-500/15 text-emerald-400' : 'bg-rose-500/15 text-rose-400'"
                              x-text="meta[txType]?.badge"></span>
                        <h3 class="text-base font-extrabold text-white" x-text="meta[txType]?.title"></h3>
                        <p class="text-xs text-slate-400 mt-0.5" x-text="meta[txType]?.subtitle"></p>
                    </div>
                    <button type="button" @click="modalOpen = false"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('wallet.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="type" :value="txType">

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Platform</label>
                        <select name="platform_id" x-model="selectedPlatformIdModal"
                                class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500"
                                required>
                            <option value="">Pilih platform...</option>
                            @foreach ($platforms->where('has_wallet', true) as $p)
                                <option value="{{ $p->id }}"
                                        {{ (old('platform_id') == $p->id) ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('platform_id')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Tanggal</label>
                        <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                               class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500"
                               required>
                        <x-input-error :messages="$errors->get('date')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Nominal (Rp)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                            <input type="number" name="amount" min="1" value="{{ old('amount') }}" placeholder="50000"
                                   class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl pl-11 pr-4 py-2.5 text-sm text-white font-bold tabular-nums-currency focus:outline-none focus:border-emerald-500"
                                   required>
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Catatan (Opsional)</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Keterangan tambahan..."
                               class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                        <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                    </div>

                    <div class="pt-2 flex items-center gap-2.5">
                        <button type="button" @click="modalOpen = false"
                                class="flex-1 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl font-bold text-xs transition shadow-lg"
                                :class="meta[txType]?.isPlus ? 'bg-emerald-500 hover:bg-emerald-400 text-slate-950 shadow-emerald-500/20' : 'bg-rose-500 hover:bg-rose-400 text-white shadow-rose-500/20'">
                            Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
