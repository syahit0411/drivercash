@php
    /** @var array $data */
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ __('Dashboard Keuangan') }}</h1>
            <p class="text-[11px] sm:text-xs text-slate-400">{{ __('Ringkasan performa & arus kas harian Anda') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Mobile Quick Actions (visible on < md) -->
        <div class="flex md:hidden items-center gap-2.5">
            <a href="{{ route('incomes.create') }}"
               class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition shadow-md shadow-emerald-500/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>{{ __('Catat Pendapatan') }}</span>
            </a>
            <a href="{{ route('expenses.create') }}"
               class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-700/80 font-semibold text-xs transition">
                <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                </svg>
                <span>{{ __('Catat Pengeluaran') }}</span>
            </a>
        </div>

        <!-- TIER 1: PRIMARY KPI CARDS (HARI INI) -->
        <section aria-label="Ringkasan Hari Ini">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-slate-400">{{ __('Performa Hari Ini') }}</h2>
                <span class="text-[11px] text-slate-500 font-medium">{{ __('modules.real_time') }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <!-- 1. Pendapatan Hari Ini -->
                <div class="saas-card saas-card-hover rounded-2xl p-5 relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-emerald-500/10 blur-2xl group-hover:bg-emerald-500/15 transition"></div>
                    <div class="flex items-center justify-between relative">
                        <span class="text-xs font-semibold text-slate-400">{{ __('Pendapatan Hari Ini') }}</span>
                        <div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-2xl sm:text-[28px] font-extrabold text-white tabular-nums-currency mt-3 relative">
                        Rp {{ number_format($data['today']['income'], 0, ',', '.') }}
                    </div>
                    <div class="mt-3 flex items-center justify-between relative">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-500/10 border border-emerald-500/20 text-[11px] font-semibold text-emerald-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                            </svg>
                            {{ $data['today']['orders'] }} {{ __('modules.order_unit') }}
                        </span>
                        <a href="{{ route('incomes.index') }}" class="text-[11px] text-slate-400 hover:text-emerald-400 font-medium transition">{{ __('Detail') }} &rarr;</a>
                    </div>
                </div>

                <!-- 2. Pengeluaran Hari Ini -->
                <div class="saas-card saas-card-hover rounded-2xl p-5 relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-rose-500/10 blur-2xl group-hover:bg-rose-500/15 transition"></div>
                    <div class="flex items-center justify-between relative">
                        <span class="text-xs font-semibold text-slate-400">{{ __('Pengeluaran Hari Ini') }}</span>
                        <div class="w-9 h-9 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-2xl sm:text-[28px] font-extrabold text-rose-400 tabular-nums-currency mt-3 relative">
                        Rp {{ number_format($data['today']['expenses'], 0, ',', '.') }}
                    </div>
                    <div class="mt-3 flex items-center justify-between relative">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-500/10 border border-rose-500/20 text-[11px] font-semibold text-rose-400">
                            {{ $data['today']['expense_count'] }} {{ __('modules.transaction_unit') }}
                        </span>
                        <a href="{{ route('expenses.index') }}" class="text-[11px] text-slate-400 hover:text-rose-400 font-medium transition">{{ __('Detail') }} &rarr;</a>
                    </div>
                </div>

                <!-- 3. Keuntungan Bersih Hari Ini -->
                <div class="saas-card saas-card-hover rounded-2xl p-5 relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-emerald-500/10 blur-2xl group-hover:bg-emerald-500/15 transition"></div>
                    <div class="flex items-center justify-between relative">
                        <span class="text-xs font-semibold text-slate-400">{{ __('Keuntungan Bersih') }}</span>
                        <div class="w-9 h-9 rounded-xl {{ $data['today']['net_income'] >= 0 ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-rose-500/10 border-rose-500/20 text-rose-400' }} border flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-2xl sm:text-[28px] font-extrabold {{ $data['today']['net_income'] >= 0 ? 'text-emerald-400' : 'text-rose-400' }} tabular-nums-currency mt-3 relative">
                        Rp {{ number_format($data['today']['net_income'], 0, ',', '.') }}
                    </div>
                    <div class="mt-3 flex items-center justify-between relative">
                        <span class="text-[11px] font-medium text-slate-400">{{ __('Laba bersih hari ini') }}</span>
                        <span class="w-2 h-2 rounded-full {{ $data['today']['net_income'] >= 0 ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                    </div>
                </div>

                <!-- 4. Saldo Aplikasi -->
                <div class="saas-card saas-card-hover rounded-2xl p-5 relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-amber-500/10 blur-2xl group-hover:bg-amber-500/15 transition"></div>
                    <div class="flex items-center justify-between relative">
                        <span class="text-xs font-semibold text-slate-400">{{ __('Saldo Aplikasi') }}</span>
                        <div class="w-9 h-9 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-2xl sm:text-[28px] font-extrabold text-amber-400 tabular-nums-currency mt-3 relative">
                        Rp {{ number_format($data['maxim_balance'], 0, ',', '.') }}
                    </div>
                    <div class="mt-3 flex items-center justify-between relative">
                        <span class="text-[11px] font-medium text-slate-400">{{ __('Saldo dompet aktif') }}</span>
                        <a href="{{ route('maxim-wallet.index') }}" class="text-[11px] font-semibold text-amber-400 hover:text-amber-300 transition">{{ __('Kelola') }} &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- TIER 2: MONTHLY PERFORMANCE STRIP -->
        <section aria-label="Ringkasan Bulan Ini">
            <div class="saas-card rounded-2xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-800/80 flex items-center justify-between bg-slate-900/40">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <h2 class="text-xs font-bold uppercase tracking-[0.12em] text-slate-300">
                            {{ __('Ringkasan Bulan') }} {{ now()->translatedFormat('F Y') }}
                        </h2>
                    </div>
                    <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 transition">
                        {{ __('Laporan Lengkap') }} &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-800/80">
                    <!-- 5. Pendapatan Bulan Ini -->
                    <div class="p-5">
                        <span class="text-xs font-medium text-slate-400 block">{{ __('Pendapatan Bulan Ini') }}</span>
                        <div class="text-xl sm:text-2xl font-extrabold text-white tabular-nums-currency mt-1.5">
                            Rp {{ number_format($data['month']['income'], 0, ',', '.') }}
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">
                            {{ __('modules.total_label') }} <strong class="text-slate-200">{{ $data['month']['orders'] }}</strong> {{ __('modules.orders_completed') }}
                        </span>
                    </div>

                    <!-- 6. Pengeluaran Bulan Ini -->
                    <div class="p-5">
                        <span class="text-xs font-medium text-slate-400 block">{{ __('Pengeluaran Bulan Ini') }}</span>
                        <div class="text-xl sm:text-2xl font-extrabold text-rose-400 tabular-nums-currency mt-1.5">
                            Rp {{ number_format($data['month']['expenses'], 0, ',', '.') }}
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">
                            {{ __('modules.total_label') }} <strong class="text-slate-200">{{ $data['month']['expense_count'] }}</strong> {{ __('modules.operational_tx') }}
                        </span>
                    </div>

                    <!-- 7. Pendapatan Bersih Bulan Ini -->
                    <div class="p-5">
                        <span class="text-xs font-medium text-slate-400 block">{{ __('Keuntungan Bersih Bulan Ini') }}</span>
                        <div class="text-xl sm:text-2xl font-extrabold text-emerald-400 tabular-nums-currency mt-1.5">
                            Rp {{ number_format($data['month']['net_income'], 0, ',', '.') }}
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">
                            {{ __('modules.avg_label') }} <strong class="text-slate-200">Rp {{ number_format($data['month']['avg_daily_net'] ?? $data['month']['avg_daily_income'], 0, ',', '.') }}</strong>{{ __('modules.per_day') }}
                        </span>
                    </div>

                    <!-- 8. Alokasi Uang -->
                    <div class="p-5">
                        <span class="text-xs font-medium text-slate-400 block">{{ __('Total Alokasi Dana') }}</span>
                        <div class="text-xl sm:text-2xl font-extrabold text-emerald-400 tabular-nums-currency mt-1.5">
                            Rp {{ number_format($data['total_allocated'], 0, ',', '.') }}
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">
                            {{ __('modules.spread_across') }} <strong class="text-slate-200">{{ count($data['allocations']) }}</strong> {{ __('modules.allocation_posts') }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- TIER 3: MODERN ANALYTICS CHARTS -->
        <section aria-label="Visualisasi Grafik Keuangan" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left: Grafik Pendapatan -->
            <div class="saas-card rounded-2xl p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <div>
                        <h2 class="text-sm font-bold text-white tracking-tight">{{ __('Tren Pendapatan') }}</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ __('Pemasukan harian driver online') }}</p>
                    </div>
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-900 border border-slate-800 text-[11px] font-semibold">
                        <button type="button" data-chart-range="7" data-target="income"
                                class="chart-range-btn px-2.5 py-1 rounded-md text-slate-400 hover:text-white transition">
                            {{ __('7 Hari') }}
                        </button>
                        <button type="button" data-chart-range="30" data-target="income"
                                class="chart-range-btn px-2.5 py-1 rounded-md bg-emerald-500/15 text-emerald-400 transition">
                            {{ __('30 Hari') }}
                        </button>
                    </div>
                </div>
                <div class="h-64 w-full">
                    <canvas id="incomeBarChart"></canvas>
                </div>
            </div>

            <!-- Right: Grafik Pengeluaran -->
            <div class="saas-card rounded-2xl p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <div>
                        <h2 class="text-sm font-bold text-white tracking-tight">{{ __('Tren Pengeluaran') }}</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ __('Biaya operasional harian') }}</p>
                    </div>
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-900 border border-slate-800 text-[11px] font-semibold">
                        <button type="button" data-chart-range="7" data-target="expense"
                                class="chart-range-btn px-2.5 py-1 rounded-md text-slate-400 hover:text-white transition">
                            {{ __('7 Hari') }}
                        </button>
                        <button type="button" data-chart-range="30" data-target="expense"
                                class="chart-range-btn px-2.5 py-1 rounded-md bg-rose-500/15 text-rose-400 transition">
                            {{ __('30 Hari') }}
                        </button>
                    </div>
                </div>
                <div class="h-64 w-full">
                    <canvas id="expenseBarChart"></canvas>
                </div>
            </div>
        </section>

        <!-- TIER 4: RECENT LEDGER & ALLOCATION BREAKDOWN -->
        <section aria-label="Aktivitas & Alokasi" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left: Transaksi Terbaru -->
            <div class="saas-card rounded-2xl p-5 sm:p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-sm font-bold text-white tracking-tight">{{ __('Transaksi Terbaru') }}</h2>
                            <p class="text-[11px] text-slate-400 mt-0.5">{{ __('Aktivitas pemasukan, pengeluaran & top-up') }}</p>
                        </div>
                        <a href="{{ route('incomes.index') }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 transition">
                            {{ __('Semua') }} &rarr;
                        </a>
                    </div>

                    <div class="divide-y divide-slate-800/70">
                        @forelse($data['recent_transactions'] as $tx)
                            <div class="flex items-center justify-between py-3 first:pt-1 last:pb-1 hover:bg-slate-800/20 -mx-2 px-2 rounded-xl transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 border border-white/5"
                                         style="background-color: {{ $tx['color'] }}1A; color: {{ $tx['color'] }};">
                                        @if($tx['type'] === 'income')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                                            </svg>
                                        @elseif($tx['type'] === 'topup')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs sm:text-sm font-semibold text-white truncate">{{ $tx['title'] }}</p>
                                        <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                                            <span>{{ \Carbon\Carbon::parse($tx['date'])->translatedFormat('d M Y') }}</span>
                                            @if(!empty($tx['subtitle']))
                                                <span class="text-slate-600">&bull;</span>
                                                <span class="truncate">{{ $tx['subtitle'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 ml-3">
                                    <span class="text-xs sm:text-sm font-bold tabular-nums-currency {{ $tx['is_positive'] ? 'text-emerald-400' : 'text-rose-400' }}">
                                        {{ $tx['is_positive'] ? '+' : '-' }} Rp {{ number_format($tx['amount'], 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center">
                                <div class="w-10 h-10 rounded-xl bg-slate-800/80 text-slate-500 mx-auto flex items-center justify-center mb-2.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <p class="text-xs font-medium text-slate-400">{{ __('modules.no_activity') }}</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('incomes.index') }}"
                   class="w-full mt-4 py-2.5 rounded-xl border border-slate-800 hover:border-slate-700 bg-slate-900/70 hover:bg-slate-800/80 text-slate-300 hover:text-white text-xs font-semibold text-center transition block">
                    {{ __('Lihat Semua Riwayat Transaksi') }}
                </a>
            </div>

            <!-- Right: Ringkasan Alokasi Uang -->
            <div class="saas-card rounded-2xl p-5 sm:p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h2 class="text-sm font-bold text-white tracking-tight">{{ __('Ringkasan Alokasi Uang') }}</h2>
                            <p class="text-[11px] text-slate-400 mt-0.5">{{ __('Distribusi penyisihan dana driver') }}</p>
                        </div>
                        <a href="{{ route('allocations.index') }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 transition">
                            {{ __('Atur') }} &rarr;
                        </a>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        <!-- Donut Chart with Center Label -->
                        <div class="relative w-44 h-44 shrink-0 flex items-center justify-center">
                            <canvas id="allocationDoughnutChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center px-3">
                                <span class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold">{{ __('modules.total') }}</span>
                                <span class="text-xs font-extrabold text-white tabular-nums-currency mt-0.5">
                                    Rp {{ number_format($data['total_allocated'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Legend List -->
                        <div class="flex-1 w-full space-y-3">
                            @foreach($data['allocations'] as $alloc)
                                @php $pct = $alloc['display_percentage'] ?? $alloc['percentage']; @endphp
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <div class="flex items-center gap-2 truncate">
                                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $alloc['color'] }};"></span>
                                            <span class="text-slate-200 font-semibold truncate">{{ $alloc['name'] }}</span>
                                        </div>
                                        <div class="text-right shrink-0 tabular-nums-currency">
                                            <span class="text-white font-bold">Rp {{ number_format($alloc['amount'], 0, ',', '.') }}</span>
                                            <span class="text-slate-400 text-[11px] ml-1">({{ $pct }}%)</span>
                                        </div>
                                    </div>
                                    <div class="w-full h-1.5 rounded-full bg-slate-800/80 overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-500"
                                             style="width: {{ min(100, max(0, $pct)) }}%; background-color: {{ $alloc['color'] }};"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Total Alokasi Footer -->
                <div class="border-t border-slate-800/80 pt-3.5 mt-5 flex items-center justify-between">
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider">{{ __('Total Dialokasikan') }}</span>
                    <span class="text-base font-extrabold text-emerald-400 tabular-nums-currency">
                        Rp {{ number_format($data['total_allocated'], 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </section>
    </div>

    <!-- Chart Data Payloads -->
    <script id="chart-data-payload" type="application/json">
        {
            "chart30": @json($data['chart30']),
            "allocations": @json($data['allocations'])
        }
    </script>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const payloadEl = document.getElementById('chart-data-payload');
            if (!payloadEl) return;

            let parsed;
            try {
                parsed = JSON.parse(payloadEl.textContent);
            } catch (e) {
                console.error('Failed to parse chart payload:', e);
                return;
            }

            const chart30 = parsed.chart30 || { labels: [], income: [], expenses: [] };
            const allocations = parsed.allocations || [];

            const formatRupiah = (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
            const formatCompact = (val) => {
                if (val >= 1000000) return (val / 1000000).toFixed(val % 1000000 === 0 ? 0 : 1) + 'M';
                if (val >= 1000) return (val / 1000).toFixed(0) + 'K';
                return val;
            };

            const makeGradient = (ctx, topColor, bottomColor) => {
                const gradient = ctx.createLinearGradient(0, 0, 0, 260);
                gradient.addColorStop(0, topColor);
                gradient.addColorStop(1, bottomColor);
                return gradient;
            };

            const commonBarOptions = (tooltipBodyColor, tooltipPrefix) => ({
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0B1120',
                        titleColor: '#F8FAFC',
                        bodyColor: tooltipBodyColor,
                        borderColor: 'rgba(148, 163, 184, 0.2)',
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            label: (ctx) => tooltipPrefix + ': ' + formatRupiah(ctx.parsed.y)
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: {
                            color: '#64748B',
                            font: { size: 10, family: "'Plus Jakarta Sans', sans-serif" },
                            maxTicksLimit: 7,
                            maxRotation: 0,
                            autoSkip: true,
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.08)',
                            tickLength: 0,
                        },
                        ticks: {
                            color: '#64748B',
                            font: { size: 10, family: "'Plus Jakarta Sans', sans-serif" },
                            maxTicksLimit: 5,
                            padding: 8,
                            callback: (val) => formatCompact(val)
                        }
                    }
                }
            });

            let incomeChartInstance = null;
            let expenseChartInstance = null;

            // 1. Income Bar Chart
            const incomeCanvas = document.getElementById('incomeBarChart');
            if (incomeCanvas) {
                const ctx = incomeCanvas.getContext('2d');
                incomeChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: chart30.labels,
                        datasets: [{
                            data: chart30.income,
                            backgroundColor: makeGradient(ctx, '#10B981', 'rgba(16, 185, 129, 0.25)'),
                            hoverBackgroundColor: '#34D399',
                            borderRadius: { topLeft: 5, topRight: 5 },
                            borderSkipped: 'bottom',
                            barPercentage: 0.65,
                            categoryPercentage: 0.82,
                        }]
                    },
                    options: commonBarOptions('#34D399', @json(__('Pendapatan')))
                });
            }

            // 2. Expense Bar Chart
            const expenseCanvas = document.getElementById('expenseBarChart');
            if (expenseCanvas) {
                const ctx = expenseCanvas.getContext('2d');
                expenseChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: chart30.labels,
                        datasets: [{
                            data: chart30.expenses,
                            backgroundColor: makeGradient(ctx, '#EF4444', 'rgba(239, 68, 68, 0.25)'),
                            hoverBackgroundColor: '#F87171',
                            borderRadius: { topLeft: 5, topRight: 5 },
                            borderSkipped: 'bottom',
                            barPercentage: 0.65,
                            categoryPercentage: 0.82,
                        }]
                    },
                    options: commonBarOptions('#F87171', @json(__('Pengeluaran')))
                });
            }

            // Range toggle (7 Hari vs 30 Hari)
            document.querySelectorAll('.chart-range-btn').forEach((btn) => {
                btn.addEventListener('click', function () {
                    const range = parseInt(this.dataset.chartRange, 10);
                    const target = this.dataset.target;
                    const chart = target === 'income' ? incomeChartInstance : expenseChartInstance;
                    const sourceData = target === 'income' ? chart30.income : chart30.expenses;
                    if (!chart) return;

                    // Update active button styles
                    const siblings = this.parentElement.querySelectorAll('.chart-range-btn');
                    siblings.forEach((el) => {
                        el.classList.remove('bg-emerald-500/15', 'text-emerald-400', 'bg-rose-500/15', 'text-rose-400');
                        el.classList.add('text-slate-400');
                    });
                    this.classList.remove('text-slate-400');
                    if (target === 'income') {
                        this.classList.add('bg-emerald-500/15', 'text-emerald-400');
                    } else {
                        this.classList.add('bg-rose-500/15', 'text-rose-400');
                    }

                    const sliceCount = range === 7 ? 7 : chart30.labels.length;
                    chart.data.labels = chart30.labels.slice(-sliceCount);
                    chart.data.datasets[0].data = sourceData.slice(-sliceCount);
                    chart.update();
                });
            });

            // 3. Doughnut Chart Alokasi Uang
            const doughnutCanvas = document.getElementById('allocationDoughnutChart');
            if (doughnutCanvas && allocations.length > 0) {
                const isDark = document.documentElement.classList.contains('dark');
                const total = allocations.reduce((acc, a) => acc + (Number(a.amount) || 0), 0);
                const isZero = total <= 0;

                const labels = isZero ? ['Belum ada alokasi'] : allocations.map(a => a.name);
                const amounts = isZero ? [1] : allocations.map(a => a.amount);
                const bgColors = isZero ? [isDark ? '#1E293B' : '#E2E8F0'] : allocations.map(a => a.color);

                new Chart(doughnutCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: amounts,
                            backgroundColor: bgColors,
                            borderColor: isDark ? '#111827' : '#FFFFFF',
                            borderWidth: 3,
                            hoverOffset: isZero ? 0 : 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '74%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: !isZero,
                                backgroundColor: '#0B1120',
                                titleColor: '#F8FAFC',
                                bodyColor: '#94A3B8',
                                borderColor: 'rgba(148, 163, 184, 0.2)',
                                borderWidth: 1,
                                padding: 10,
                                cornerRadius: 10,
                                callbacks: {
                                    label: (ctx) => ' ' + ctx.label + ': ' + formatRupiah(ctx.parsed)
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
