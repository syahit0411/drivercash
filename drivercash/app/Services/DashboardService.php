<?php

namespace App\Services;

use App\Models\DriverPlatform;
use App\Models\MaximWalletTransaction;
use App\Models\User;
use Carbon\Carbon;

class DashboardService
{
    public function __construct(
        protected FinanceCalculationService $financeService
    ) {}

    public function getDashboardData(User $user): array
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Hari Ini
        $todayIncome       = $this->financeService->getTotalIncome($user, $today->copy(), $today->copy());
        $todayOrders       = $this->financeService->getTotalOrders($user, $today->copy(), $today->copy());
        $todayExpenses     = $this->financeService->getTotalExpenses($user, $today->copy(), $today->copy());
        $todayExpenseCount = $this->financeService->getExpenseCount($user, $today->copy(), $today->copy());
        $todayNet          = $todayIncome - $todayExpenses;

        // Bulan Ini
        $monthIncome       = $this->financeService->getTotalIncome($user, $startOfMonth, $endOfMonth);
        $monthOrders       = $this->financeService->getTotalOrders($user, $startOfMonth, $endOfMonth);
        $monthExpenses     = $this->financeService->getTotalExpenses($user, $startOfMonth, $endOfMonth);
        $monthExpenseCount = $this->financeService->getExpenseCount($user, $startOfMonth, $endOfMonth);
        $monthNet          = $monthIncome - $monthExpenses;

        // Rata-rata per hari bulan ini (bug fix: hapus hardcoded 6300000)
        $daysPassed     = max(1, $today->day);
        $avgDailyIncome = (int) round($monthIncome / $daysPassed);
        $avgDailyNet    = (int) round($monthNet / $daysPassed);

        // Saldo semua platform (atau fallback ke maxim_wallet_settings)
        $walletBalance = $this->financeService->getCurrentMaximBalance($user);

        // Alokasi Uang
        $allocations = $user->moneyAllocations()->where('is_active', true)->get();
        $colors = ['#06B6D4', '#3B82F6', '#F59E0B', '#EF4444', '#8B5CF6', '#10B981', '#EC4899'];

        $allocationsFormatted = $allocations->map(function ($alloc, $index) use ($monthIncome, $colors) {
            $amount = $alloc->getCalculatedAmount($monthIncome);

            return [
                'id'         => $alloc->id,
                'name'       => $alloc->name,
                'percentage' => (float) $alloc->percentage,
                'amount'     => $amount,
                'color'      => $alloc->color ?? $colors[$index % count($colors)],
            ];
        });

        $totalAllocated = $allocationsFormatted->sum('amount');

        if ($totalAllocated > 0) {
            $allocationsFormatted = $allocationsFormatted->map(function ($item) use ($totalAllocated) {
                $item['display_percentage'] = round(($item['amount'] / $totalAllocated) * 100, 1);
                return $item;
            });
        }

        // Chart 30 Hari Terakhir
        $chart30 = $this->financeService->getDailyBarChartData($user, 30);

        // Transaksi Terbaru (Gabungan Pendapatan, Pengeluaran & Wallet)
        $recentIncomes = $user->incomeEntries()
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'type'        => 'income',
                'title'       => __('Pendapatan'),
                'date'        => $item->date,
                'amount'      => $item->total_income,
                'is_positive' => true,
                'color'       => '#10B981',
                'subtitle'    => $item->total_orders . ' ' . __('modules.orders_completed'),
            ]);

        $recentExpenses = $user->expenses()
            ->with('category')
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'type'        => 'expense',
                'title'       => $item->category?->name ?? __('Pengeluaran'),
                'date'        => $item->date,
                'amount'      => $item->amount,
                'is_positive' => false,
                'color'       => $item->category?->color ?? '#EF4444',
                'subtitle'    => ucfirst($item->payment_method),
            ]);

        $recentWalletTopups = $user->maximWalletTransactions()
            ->with('platform')
            ->where('type', MaximWalletTransaction::TYPE_TOPUP)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(3)
            ->get()
            ->map(fn($item) => [
                'type'        => 'topup',
                'title'       => __('modules.topup_wallet_title'),
                'date'        => $item->date,
                'amount'      => $item->amount,
                'is_positive' => true,
                'color'       => $item->platform?->color ?? '#3B82F6',
                'subtitle'    => $item->platform?->name ?? __('modules.topup_wallet_sub'),
            ]);

        $recentTransactions = $recentIncomes
            ->concat($recentExpenses)
            ->concat($recentWalletTopups)
            ->sortByDesc(fn($item) => $item['date']->timestamp)
            ->take(6)
            ->values();

        return [
            'today' => [
                'income'        => $todayIncome,
                'orders'        => $todayOrders,
                'expenses'      => $todayExpenses,
                'expense_count' => $todayExpenseCount,
                'net_income'    => $todayNet,
            ],
            'month' => [
                'income'           => $monthIncome,
                'orders'           => $monthOrders,
                'expenses'         => $monthExpenses,
                'expense_count'    => $monthExpenseCount,
                'net_income'       => $monthNet,
                'avg_daily_income' => $avgDailyIncome,
                'avg_daily_net'    => $avgDailyNet,
            ],
            'maxim_balance'       => $walletBalance,
            'total_allocated'     => $totalAllocated,
            'chart30'             => $chart30,
            'recent_transactions' => $recentTransactions,
            'allocations'         => $allocationsFormatted,
        ];
    }
}
