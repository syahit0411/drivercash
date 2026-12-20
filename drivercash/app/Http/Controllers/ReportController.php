<?php

namespace App\Http\Controllers;

use App\Models\DriverPlatform;
use App\Services\FinanceCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        protected FinanceCalculationService $financeService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfMonth();

        $selectedPeriod = $request->input('period', 'custom');
        $selectedPlatformId = $request->input('platform_id') ?: null;

        // Handle period shortcuts
        if ($request->filled('period') && !$request->filled('start_date')) {
            [$startDate, $endDate] = $this->resolvePeriod($selectedPeriod);
        }

        // Filter export
        if ($request->input('export') === 'csv') {
            return $this->exportCsv($user, $startDate, $endDate);
        }

        $totalIncome = $this->financeService->getTotalIncome($user, $startDate, $endDate, $selectedPlatformId);
        $totalExpenses = $this->financeService->getTotalExpenses($user, $startDate, $endDate);
        $profit = $totalIncome - $totalExpenses;
        $totalOrders = $this->financeService->getTotalOrders($user, $startDate, $endDate, $selectedPlatformId);
        $expensesByCategory = $this->financeService->getExpensesByCategory($user, $startDate, $endDate);
        $incomeByPlatform = $this->financeService->getIncomeByPlatform($user, $startDate, $endDate);

        $days = max(1, $startDate->diffInDays($endDate) + 1);
        $avgDailyIncome = (int) round($totalIncome / $days);
        $avgDailyExpenses = (int) round($totalExpenses / $days);

        // Alokasi uang bulan ini
        $allocations = $user->moneyAllocations()->where('is_active', true)->get();
        $monthlyIncomeForAlloc = $this->financeService->getTotalIncome(
            $user,
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth()
        );
        $totalAllocated = $allocations->sum(fn($a) => $a->getCalculatedAmount($monthlyIncomeForAlloc));
        $totalCurrentAmount = $allocations->sum('current_amount');
        $unallocated = $monthlyIncomeForAlloc - $totalAllocated;

        // Rekap harian untuk grafik (dalam rentang filter)
        $chartData = $this->buildChartData($user, $startDate, $endDate);

        // Rekap pendapatan harian dalam periode
        $incomes = $user->incomeEntries()
            ->with('platform')
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->when($selectedPlatformId, fn($q) => $q->where('platform_id', $selectedPlatformId))
            ->orderBy('date', 'desc')
            ->get();

        // Rekap pengeluaran dalam periode
        $expenses = $user->expenses()
            ->with('category')
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->orderBy('date', 'desc')
            ->get();

        // Platform list untuk filter
        $platforms = $user->driverPlatforms()->where('is_active', true)->orderBy('name')->get();

        return view('reports.index', compact(
            'startDate', 'endDate', 'totalIncome', 'totalExpenses',
            'profit', 'totalOrders', 'expensesByCategory', 'incomeByPlatform',
            'avgDailyIncome', 'avgDailyExpenses', 'incomes', 'expenses',
            'allocations', 'totalAllocated', 'totalCurrentAmount', 'unallocated',
            'monthlyIncomeForAlloc', 'chartData', 'platforms', 'selectedPlatformId',
            'selectedPeriod',
        ));
    }

    /**
     * Export CSV
     */
    public function exportCsv($user, Carbon $startDate, Carbon $endDate): StreamedResponse
    {
        $filename = 'Laporan-DriverCash-' . $startDate->format('Ymd') . '-' . $endDate->format('Ymd') . '.csv';

        $incomes = $user->incomeEntries()
            ->with('platform')
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->orderBy('date', 'asc')
            ->get();

        $expenses = $user->expenses()
            ->with('category')
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->orderBy('date', 'asc')
            ->get();

        return response()->stream(function () use ($incomes, $expenses) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel baca karakter Indonesia dengan benar
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['Tipe', 'Tanggal', 'Platform/Kategori', 'Order/Jumlah Tx', 'Nominal (Rp)', 'Metode/Catatan']);

            foreach ($incomes as $inc) {
                fputcsv($handle, [
                    'Pendapatan',
                    $inc->date->format('Y-m-d'),
                    $inc->platform?->name ?? 'Umum',
                    $inc->total_orders . ' order',
                    $inc->total_income,
                    $inc->notes ?? '-',
                ]);
            }

            foreach ($expenses as $exp) {
                fputcsv($handle, [
                    'Pengeluaran',
                    $exp->date->format('Y-m-d'),
                    $exp->category?->name ?? 'Operasional',
                    1,
                    -$exp->amount,
                    $exp->payment_method . ($exp->notes ? ' - ' . $exp->notes : ''),
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Export Excel (sebagai XLSX via CSV dengan proper headers)
     * Karena tidak ada library tambahan, ini tetap CSV tapi dengan ekstensi .xlsx
     * dan format yang kompatibel dengan Excel.
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $user = $request->user();
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();
        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfMonth();

        return $this->exportCsv($user, $startDate, $endDate);
    }

    /**
     * Hitung data harian untuk chart dalam rentang tanggal yang diberikan
     */
    protected function buildChartData($user, Carbon $start, Carbon $end): array
    {
        $days = min(60, $start->diffInDays($end) + 1);
        $labels = [];
        $incomeData = [];
        $expenseData = [];

        $incomesByDate = $user->incomeEntries()
            ->whereDate('date', '>=', $start->format('Y-m-d'))
            ->whereDate('date', '<=', $end->format('Y-m-d'))
            ->get()
            ->groupBy(fn($item) => Carbon::parse($item->date)->format('Y-m-d'));

        $expensesByDate = $user->expenses()
            ->whereDate('date', '>=', $start->format('Y-m-d'))
            ->whereDate('date', '<=', $end->format('Y-m-d'))
            ->get()
            ->groupBy(fn($item) => Carbon::parse($item->date)->format('Y-m-d'));

        // Jika lebih dari 31 hari, group per minggu
        if ($days > 31) {
            return $this->buildWeeklyChartData($user, $start, $end);
        }

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $dateKey = $date->format('Y-m-d');
            $labels[] = $date->translatedFormat('d M');

            $incomeData[] = isset($incomesByDate[$dateKey])
                ? (int) $incomesByDate[$dateKey]->sum('total_income')
                : 0;
            $expenseData[] = isset($expensesByDate[$dateKey])
                ? (int) $expensesByDate[$dateKey]->sum('amount')
                : 0;
        }

        return ['labels' => $labels, 'income' => $incomeData, 'expenses' => $expenseData];
    }

    protected function buildWeeklyChartData($user, Carbon $start, Carbon $end): array
    {
        $labels = [];
        $incomeData = [];
        $expenseData = [];

        $current = $start->copy()->startOfWeek();
        while ($current <= $end) {
            $weekEnd = $current->copy()->endOfWeek();
            if ($weekEnd > $end) $weekEnd = $end->copy();

            $labels[] = $current->format('d M') . '-' . $weekEnd->format('d M');

            $incomeData[] = $this->financeService->getTotalIncome($user, $current, $weekEnd);
            $expenseData[] = $this->financeService->getTotalExpenses($user, $current, $weekEnd);

            $current->addWeek();
        }

        return ['labels' => $labels, 'income' => $incomeData, 'expenses' => $expenseData];
    }

    protected function resolvePeriod(string $period): array
    {
        return match($period) {
            'today'     => [Carbon::today(), Carbon::today()],
            'this_week' => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'last_week' => [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()],
            'this_month'=> [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
            'last_month'=> [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()],
            default     => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
        };
    }
}
