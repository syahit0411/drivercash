@php
    /** @var \Carbon\Carbon $startDate */
    /** @var \Carbon\Carbon $endDate */
    /** @var int $totalIncome */
    /** @var int $totalExpenses */
    /** @var int $profit */
    /** @var int $totalOrders */
    /** @var int $avgDailyIncome */
    /** @var int $avgDailyExpenses */
    /** @var array $expensesByCategory */
    /** @var array $incomeByPlatform */
    /** @var \Illuminate\Database\Eloquent\Collection $incomes */
    /** @var \Illuminate\Database\Eloquent\Collection $expenses */
    /** @var int $totalAllocated */
    /** @var int $totalCurrentAmount */
    /** @var int $unallocated */
    /** @var int $monthlyIncomeForAlloc */
    /** @var array $chartData */
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">{{ __('modules.reports.title') }}</h1>
                <p class="text-xs text-slate-400">{{ __('modules.reports.subtitle') }}</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('reports.index', array_merge(request()->except('export'), ['export' => 'csv'])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 font-bold text-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>{{ __('modules.reports.export_csv') }}</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Card -->
        <div class="saas-card rounded-2xl p-5">
            <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
                <!-- Period Shortcut Buttons -->
                <div class="w-full flex flex-wrap gap-2 mb-3 pb-3 border-b border-slate-800">
                    @foreach([
                        'today' => 'Hari Ini',
                        'this_week' => 'Minggu Ini',
                        'last_week' => 'Minggu Lalu',
                        'this_month' => 'Bulan Ini',
                        'last_month' => 'Bulan Lalu',
                    ] as $val => $label)
                        <a href="{{ route('reports.index', ['period' => $val] + (request()->has('platform_id') ? ['platform_id' => request()->platform_id] : [])) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-semibold transition border {{ $selectedPeriod === $val ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30' : 'bg-slate-800 text-slate-400 border-slate-700 hover:border-slate-600 hover:text-slate-200' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">{{ __('modules.incomes.start_date') }}</label>
                    <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}"
                           class="bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">{{ __('modules.incomes.end_date') }}</label>
                    <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}"
                           class="bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Platform</label>
                    <select name="platform_id"
                            class="bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                        <option value="">Semua Platform</option>
                        @foreach ($platforms as $p)
                            <option value="{{ $p->id }}" {{ $selectedPlatformId == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="py-2 px-5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-xs transition">
                        {{ __('modules.reports.apply_filter') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">{{ __('modules.reports.total_income') }}</span>
                <span class="text-xl sm:text-2xl font-bold text-emerald-400">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400 block mt-1">{{ number_format($totalOrders) }} order</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">{{ __('modules.reports.total_expenses') }}</span>
                <span class="text-xl sm:text-2xl font-bold text-rose-400">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400 block mt-1">{{ $expenses->count() }} transaksi</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">{{ __('modules.reports.net_profit') }}</span>
                <span class="text-xl sm:text-2xl font-bold {{ $profit >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                    Rp {{ number_format(abs($profit), 0, ',', '.') }}
                </span>
                <span class="text-xs text-slate-400 block mt-1">{{ $profit >= 0 ? '▲ Surplus' : '▼ Defisit' }}</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">{{ __('modules.reports.avg_daily') }}</span>
                <span class="text-xl sm:text-2xl font-bold text-teal-300">Rp {{ number_format($avgDailyIncome, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400 block mt-1">Rata-rata per hari</span>
            </div>
        </div>

        <!-- Alokasi Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Total Rencana Alokasi</span>
                <span class="text-xl font-bold text-indigo-400">Rp {{ number_format($totalAllocated, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400 block mt-1">{{ $allocations->count() }} pos alokasi</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Sudah Disisihkan</span>
                <span class="text-xl font-bold text-violet-400">Rp {{ number_format($totalCurrentAmount, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400 block mt-1">Dari semua pos aktif</span>
            </div>
            <div class="saas-card rounded-2xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Sisa Belum Dialokasikan</span>
                <span class="text-xl font-bold {{ $unallocated >= 0 ? 'text-amber-400' : 'text-rose-400' }}">
                    Rp {{ number_format(abs($unallocated), 0, ',', '.') }}
                </span>
                <span class="text-xs text-slate-400 block mt-1">{{ $unallocated < 0 ? 'Melebihi pendapatan!' : 'Dari pendapatan bulan ini' }}</span>
            </div>
        </div>

        <!-- GRAFIK PENDAPATAN VS PENGELUARAN -->
        <div class="saas-card rounded-2xl p-6">
            <h2 class="text-sm font-bold text-white mb-4">Grafik Pendapatan & Pengeluaran</h2>
            <div class="relative h-56 sm:h-72">
                <canvas id="reportChart"></canvas>
            </div>
            <script id="report-chart-data" type="application/json">@json($chartData)</script>
        </div>

        <!-- PENDAPATAN PER PLATFORM (Pie Chart) -->
        @if (!empty($incomeByPlatform) && count($incomeByPlatform) > 1)
            <div class="saas-card rounded-2xl p-6">
                <h2 class="text-sm font-bold text-white mb-4">Pendapatan per Platform</h2>
                <div class="flex flex-col lg:flex-row items-center gap-6">
                    <div class="relative h-48 w-48 shrink-0">
                        <canvas id="platformPieChart"></canvas>
                        <script id="platform-chart-data" type="application/json">@json($incomeByPlatform)</script>
                    </div>
                    <div class="flex-1 space-y-2 w-full">
                        @foreach ($incomeByPlatform as $pData)
                            @php
                                $pct = $totalIncome > 0 ? round(($pData['total'] / $totalIncome) * 100, 1) : 0;
                            @endphp
                            <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-slate-900/60">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $pData['color'] }}"></span>
                                    <span class="text-xs font-semibold text-white">{{ $pData['platform'] }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-bold text-white">Rp {{ number_format($pData['total'], 0, ',', '.') }}</span>
                                    <span class="text-[11px] text-slate-400 ml-2">({{ $pct }}%)</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- BREAKDOWN PENGELUARAN PER KATEGORI -->
        <div class="saas-card rounded-2xl p-6">
            <h2 class="text-sm font-bold text-white mb-4">{{ __('modules.reports.expense_breakdown') }}</h2>
            @if (empty($expensesByCategory))
                <p class="text-xs text-slate-400">{{ __('modules.reports.no_expenses') }}</p>
            @else
                <div class="space-y-3">
                    @foreach ($expensesByCategory as $catData)
                        @php
                            $catPercent = $totalExpenses > 0 ? round(($catData['total'] / $totalExpenses) * 100, 1) : 0;
                        @endphp
                        <div class="p-3.5 rounded-xl bg-slate-900/60 border border-slate-800">
                            <div class="flex items-center justify-between text-xs mb-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $catData['color'] }}"></span>
                                    <span class="font-bold text-white">{{ $catData['category'] }}</span>
                                    <span class="text-slate-400">({{ $catData['count'] }} {{ __('modules.transaction_unit') }})</span>
                                </div>
                                <span class="font-bold text-white whitespace-nowrap">
                                    Rp {{ number_format($catData['total'], 0, ',', '.') }}
                                    <span class="text-slate-400 font-normal">({{ $catPercent }}%)</span>
                                </span>
                            </div>
                            <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                                <div class="h-2 rounded-full transition-all" style="width: {{ $catPercent }}%; background-color: {{ $catData['color'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- RINCIAN TABEL -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Rekap Pendapatan -->
            <div class="saas-card rounded-2xl p-6">
                <h2 class="text-sm font-bold text-white mb-4">{{ __('modules.reports.daily_income_detail') }}</h2>
                @if ($incomes->isEmpty())
                    <p class="text-xs text-slate-400">{{ __('modules.reports.no_incomes') }}</p>
                @else
                    <div class="overflow-x-auto max-h-80 overflow-y-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="text-slate-400 uppercase border-b border-slate-800 sticky top-0 bg-[#1E293B]">
                                <tr>
                                    <th class="py-2.5 px-3">{{ __('modules.date') }}</th>
                                    <th class="py-2.5 px-3">Platform</th>
                                    <th class="py-2.5 px-3">Order</th>
                                    <th class="py-2.5 px-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/60">
                                @foreach ($incomes as $inc)
                                    <tr>
                                        <td class="py-2.5 px-3 text-white font-medium">{{ $inc->date->format('d/m/Y') }}</td>
                                        <td class="py-2.5 px-3">
                                            @if ($inc->platform)
                                                <div class="flex items-center gap-1.5">
                                                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $inc->platform->color }}"></span>
                                                    <span class="text-slate-300">{{ $inc->platform->name }}</span>
                                                </div>
                                            @else
                                                <span class="text-slate-500">Umum</span>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-3 text-slate-400">{{ $inc->total_orders }}</td>
                                        <td class="py-2.5 px-3 text-right font-bold text-emerald-400">+Rp {{ number_format($inc->total_income, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Rincian Pengeluaran -->
            <div class="saas-card rounded-2xl p-6">
                <h2 class="text-sm font-bold text-white mb-4">{{ __('modules.reports.daily_expense_detail') }}</h2>
                @if ($expenses->isEmpty())
                    <p class="text-xs text-slate-400">{{ __('modules.reports.no_expenses_period') }}</p>
                @else
                    <div class="overflow-x-auto max-h-80 overflow-y-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="text-slate-400 uppercase border-b border-slate-800 sticky top-0 bg-[#1E293B]">
                                <tr>
                                    <th class="py-2.5 px-3">{{ __('modules.date') }}</th>
                                    <th class="py-2.5 px-3">{{ __('modules.expenses.category') }}</th>
                                    <th class="py-2.5 px-3">Metode</th>
                                    <th class="py-2.5 px-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/60">
                                @foreach ($expenses as $exp)
                                    <tr>
                                        <td class="py-2.5 px-3 text-white font-medium">{{ $exp->date->format('d/m/Y') }}</td>
                                        <td class="py-2.5 px-3 text-slate-300">{{ $exp->category?->name ?? 'Operasional' }}</td>
                                        <td class="py-2.5 px-3 text-slate-400">{{ ucfirst($exp->payment_method) }}</td>
                                        <td class="py-2.5 px-3 text-right font-bold text-rose-400">-Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    (function() {
        // Bar chart: Pendapatan vs Pengeluaran
        const reportData = JSON.parse(document.getElementById('report-chart-data').textContent);
        const ctx = document.getElementById('reportChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: reportData.labels,
                datasets: [
                    {
                        label: 'Pendapatan',
                        data: reportData.income,
                        backgroundColor: 'rgba(16,185,129,0.7)',
                        borderColor: '#10B981',
                        borderWidth: 1,
                        borderRadius: 4,
                    },
                    {
                        label: 'Pengeluaran',
                        data: reportData.expenses,
                        backgroundColor: 'rgba(239,68,68,0.6)',
                        borderColor: '#EF4444',
                        borderWidth: 1,
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#94A3B8', font: { size: 11 } } },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: { ticks: { color: '#475569', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.03)' } },
                    y: {
                        ticks: {
                            color: '#475569',
                            font: { size: 10 },
                            callback: v => 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : v.toLocaleString('id-ID'))
                        },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    }
                }
            }
        });

        // Pie chart: Pendapatan per Platform
        const platformEl = document.getElementById('platformPieChart');
        if (platformEl) {
            const pData = JSON.parse(document.getElementById('platform-chart-data').textContent);
            new Chart(platformEl.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: pData.map(d => d.platform),
                    datasets: [{
                        data: pData.map(d => d.total),
                        backgroundColor: pData.map(d => d.color + 'CC'),
                        borderColor: pData.map(d => d.color),
                        borderWidth: 1,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(c) {
                                    return c.label + ': Rp ' + c.raw.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        }
    })();
    </script>
    @endpush
</x-app-layout>
