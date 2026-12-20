@php
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\MoneyAllocation> $allocations */
    /** @var int $monthlyIncome */
    /** @var int $totalAllocated */
    /** @var int $totalCurrentAmount */
    /** @var int $remainingFromIncome */
    /** @var float $totalPercentage */
    /** @var \Illuminate\Database\Eloquent\Collection $recentHistories */
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">{{ __('modules.allocations.title') }}</h1>
                <p class="text-xs text-slate-400">{{ __('modules.allocations.subtitle') }}</p>
            </div>
            <a href="{{ route('allocations.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>{{ __('modules.allocations.add_btn') }}</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6"
         x-data="{
            depositModal: null,
            withdrawModal: null,
            selectedAlloc: null,
            openDeposit(id, name, maxAmount) {
                this.depositModal = id;
                this.selectedAlloc = { id, name, maxAmount };
            },
            openWithdraw(id, name, currentAmount) {
                this.withdrawModal = id;
                this.selectedAlloc = { id, name, currentAmount };
            },
         }"
         @keydown.escape.window="depositModal = null; withdrawModal = null">

        <!-- RINGKASAN BULANAN -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Pendapatan Bulan Ini</span>
                <span class="text-2xl font-bold text-emerald-400">Rp {{ number_format($monthlyIncome, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400 block mt-1">Basis perhitungan alokasi</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Total Rencana Alokasi</span>
                <span class="text-2xl font-bold text-teal-400">Rp {{ number_format($totalAllocated, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400 block mt-1">{{ $totalPercentage }}% dari pendapatan</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Sudah Disisihkan</span>
                <span class="text-2xl font-bold text-indigo-400">Rp {{ number_format($totalCurrentAmount, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400 block mt-1">Total terkumpul di semua pos</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Sisa Belum Dialokasikan</span>
                <span class="text-2xl font-bold {{ $remainingFromIncome >= 0 ? 'text-amber-400' : 'text-rose-400' }}">
                    Rp {{ number_format(abs($remainingFromIncome), 0, ',', '.') }}
                </span>
                <span class="text-xs text-slate-400 block mt-1">{{ $remainingFromIncome < 0 ? 'Melebihi pendapatan!' : 'Dari pendapatan bulan ini' }}</span>
            </div>
        </div>

        @if ($totalPercentage != 100 && $allocations->count() > 0)
            <div class="rounded-xl bg-amber-500/10 border border-amber-500/20 p-4 flex items-start gap-3">
                <svg class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <p class="text-xs font-bold text-amber-400">Total persentase: {{ $totalPercentage }}%</p>
                    <p class="text-[11px] text-amber-300/70 mt-0.5">Disarankan total alokasi 100% agar semua pendapatan terencana.</p>
                </div>
            </div>
        @endif

        <!-- KARTU ALOKASI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($allocations as $allocation)
                @php
                    $allocAmount = $allocation->getCalculatedAmount($monthlyIncome);
                    $progress = $allocation->target_amount && $allocation->target_amount > 0
                        ? min(100, round(($allocation->current_amount / $allocation->target_amount) * 100))
                        : ($allocAmount > 0 ? min(100, round(($allocation->current_amount / $allocAmount) * 100)) : 0);
                    $color = $allocation->color ?? '#10B981';
                @endphp
                <div class="saas-card rounded-2xl p-5 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full" style="background-color: {{ $color }}"></div>
                                <h3 class="text-sm font-bold text-white">{{ $allocation->name }}</h3>
                            </div>
                            <div class="flex items-center gap-1.5">
                                @if ($allocation->allocation_type === 'percentage')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        {{ $allocation->percentage }}%
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                        Nominal
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">Rencana</span>
                                <span class="font-bold text-white">Rp {{ number_format($allocAmount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">Terkumpul</span>
                                <span class="font-bold" style="color: {{ $color }}">Rp {{ number_format($allocation->current_amount, 0, ',', '.') }}</span>
                            </div>

                            @if ($allocation->target_amount)
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-400">Target</span>
                                    <span class="font-semibold text-slate-300">Rp {{ number_format($allocation->target_amount, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>

                        @if ($allocAmount > 0 || $allocation->target_amount)
                            <div class="mt-3 space-y-1.5">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-500">Progress</span>
                                    <span class="font-semibold text-slate-300">{{ $progress }}%</span>
                                </div>
                                <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                                    <div class="h-1.5 rounded-full transition-all" style="width: {{ $progress }}%; background-color: {{ $color }}"></div>
                                </div>
                            </div>
                        @endif

                        @if ($allocation->notes)
                            <p class="text-[11px] text-slate-500 mt-2 italic">{{ $allocation->notes }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-800/80">
                        <!-- Tombol Tambah Dana -->
                        <button type="button"
                                @click="openDeposit({{ $allocation->id }}, '{{ addslashes($allocation->name) }}', {{ $remainingFromIncome }})"
                                class="flex-1 py-1.5 rounded-lg bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-400 text-xs font-bold transition">
                            + Sisihkan
                        </button>
                        <!-- Tombol Tarik Dana -->
                        @if ($allocation->current_amount > 0)
                            <button type="button"
                                    @click="openWithdraw({{ $allocation->id }}, '{{ addslashes($allocation->name) }}', {{ $allocation->current_amount }})"
                                    class="flex-1 py-1.5 rounded-lg bg-amber-500/15 hover:bg-amber-500/25 text-amber-400 text-xs font-bold transition">
                                - Ambil
                            </button>
                        @endif
                        <div class="flex gap-1.5">
                            <a href="{{ route('allocations.edit', $allocation) }}"
                               class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-700 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form action="{{ route('allocations.destroy', $allocation) }}" method="POST"
                                  onsubmit="return confirm('Hapus pos alokasi {{ addslashes($allocation->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/20 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full p-12 text-center saas-card rounded-2xl">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-white mb-1">Belum ada pos alokasi</p>
                    <p class="text-xs text-slate-400 mb-4">Buat pos alokasi untuk merencanakan pengeluaran dana Anda.</p>
                    <a href="{{ route('allocations.create') }}" class="px-4 py-2 rounded-xl bg-emerald-500 text-slate-950 font-bold text-xs">
                        + {{ __('modules.allocations.add_btn') }}
                    </a>
                </div>
            @endforelse
        </div>

        <!-- RIWAYAT ALOKASI TERBARU -->
        @if ($recentHistories->count() > 0)
            <div class="saas-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-800/80">
                    <h2 class="text-sm font-bold text-white">Riwayat Penyisihan Terbaru</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">10 aktivitas terakhir pada pos alokasi Anda</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-[11px] text-slate-400 uppercase tracking-wider bg-slate-900/50 border-b border-slate-800/80">
                            <tr>
                                <th class="py-3 px-4">Tanggal</th>
                                <th class="py-3 px-4">Pos Alokasi</th>
                                <th class="py-3 px-4">Aksi</th>
                                <th class="py-3 px-4 text-right">Jumlah</th>
                                <th class="py-3 px-4">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @foreach ($recentHistories as $history)
                                <tr class="hover:bg-slate-900/40 transition">
                                    <td class="py-3 px-4 text-white font-medium">
                                        {{ $history->allocation_date->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-200">
                                        {{ $history->allocation?->name ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        @if ($history->action === 'add')
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 text-[11px] font-bold">Sisihkan</span>
                                        @elseif ($history->action === 'withdraw')
                                            <span class="px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-400 text-[11px] font-bold">Ambil</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-slate-700 text-slate-300 text-[11px] font-bold">Koreksi</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right font-bold tabular-nums-currency {{ $history->action === 'add' ? 'text-emerald-400' : 'text-amber-400' }}">
                                        {{ $history->action === 'add' ? '+' : '-' }} Rp {{ number_format($history->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-400 max-w-[160px] truncate">{{ $history->notes ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- MODAL SISIHKAN DANA -->
        @foreach ($allocations as $allocation)
            <div x-show="depositModal === {{ $allocation->id }}" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100">
                <div @click.away="depositModal = null"
                     class="w-full max-w-sm rounded-2xl bg-[#111827] border border-slate-700/80 shadow-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400">SISIHKAN DANA</span>
                            <h3 class="text-sm font-extrabold text-white mt-0.5">{{ $allocation->name }}</h3>
                        </div>
                        <button @click="depositModal = null" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form action="{{ route('allocations.deposit', $allocation) }}" method="POST" class="p-5 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Tanggal</label>
                            <input type="date" name="allocation_date" value="{{ date('Y-m-d') }}"
                                   class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500"
                                   required>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Jumlah (Rp)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                                <input type="number" name="amount" min="1"
                                       placeholder="{{ number_format($allocation->getCalculatedAmount($monthlyIncome), 0, ',', '.') }}"
                                       class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl pl-11 pr-4 py-2.5 text-sm text-white font-bold focus:outline-none focus:border-emerald-500"
                                       required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Catatan (Opsional)</label>
                            <input type="text" name="notes" placeholder="Dari pendapatan hari ini..."
                                   class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                        </div>
                        <div class="flex gap-2.5 pt-2">
                            <button type="button" @click="depositModal = null"
                                    class="flex-1 py-2.5 rounded-xl bg-slate-800 text-slate-300 font-semibold text-xs transition hover:bg-slate-700">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition">
                                Sisihkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        <!-- MODAL AMBIL DANA -->
        @foreach ($allocations as $allocation)
            @if ($allocation->current_amount > 0)
                <div x-show="withdrawModal === {{ $allocation->id }}" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100">
                    <div @click.away="withdrawModal = null"
                         class="w-full max-w-sm rounded-2xl bg-[#111827] border border-slate-700/80 shadow-2xl overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400">AMBIL DANA</span>
                                <h3 class="text-sm font-extrabold text-white mt-0.5">{{ $allocation->name }}</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Tersedia: Rp {{ number_format($allocation->current_amount, 0, ',', '.') }}</p>
                            </div>
                            <button @click="withdrawModal = null" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <form action="{{ route('allocations.withdraw', $allocation) }}" method="POST" class="p-5 space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Tanggal</label>
                                <input type="date" name="allocation_date" value="{{ date('Y-m-d') }}"
                                       class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500"
                                       required>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Jumlah (Rp)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                                    <input type="number" name="amount" min="1" max="{{ $allocation->current_amount }}"
                                           class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl pl-11 pr-4 py-2.5 text-sm text-white font-bold focus:outline-none focus:border-emerald-500"
                                           required>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1">Maks: Rp {{ number_format($allocation->current_amount, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Alasan (Opsional)</label>
                                <input type="text" name="notes" placeholder="Untuk keperluan apa..."
                                       class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                            </div>
                            <div class="flex gap-2.5 pt-2">
                                <button type="button" @click="withdrawModal = null"
                                        class="flex-1 py-2.5 rounded-xl bg-slate-800 text-slate-300 font-semibold text-xs transition hover:bg-slate-700">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="flex-1 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs transition">
                                    Ambil Dana
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</x-app-layout>
