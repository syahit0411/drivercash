<?php

namespace App\Services;

use App\Models\DriverPlatform;
use App\Models\MaximWalletTransaction;
use App\Models\User;
use Carbon\Carbon;

class FinanceCalculationService
{
    /**
     * Hitung total pendapatan dalam rentang tanggal.
     */
    public function getTotalIncome(User $user, Carbon $startDate, Carbon $endDate, ?int $platformId = null): int
    {
        $query = $user->incomeEntries()
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'));

        if ($platformId) {
            $query->where('platform_id', $platformId);
        }

        return (int) $query->sum('total_income');
    }

    /**
     * Hitung total order dalam rentang tanggal.
     */
    public function getTotalOrders(User $user, Carbon $startDate, Carbon $endDate, ?int $platformId = null): int
    {
        $query = $user->incomeEntries()
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'));

        if ($platformId) {
            $query->where('platform_id', $platformId);
        }

        return (int) $query->sum('total_orders');
    }

    /**
     * Hitung total pengeluaran operasional aktual dalam rentang tanggal.
     */
    public function getTotalExpenses(User $user, Carbon $startDate, Carbon $endDate): int
    {
        return (int) $user->expenses()
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->sum('amount');
    }

    /**
     * Hitung jumlah transaksi pengeluaran.
     */
    public function getExpenseCount(User $user, Carbon $startDate, Carbon $endDate): int
    {
        return (int) $user->expenses()
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->count();
    }

    /**
     * Pendapatan bersih = total pendapatan - biaya operasional aktual.
     */
    public function getNetIncome(User $user, Carbon $startDate, Carbon $endDate): int
    {
        return $this->getTotalIncome($user, $startDate, $endDate)
             - $this->getTotalExpenses($user, $startDate, $endDate);
    }

    /**
     * Hitung saldo platform tertentu.
     * Rumus: initial_balance + topup + refund - expense - adjustment
     */
    public function getPlatformBalance(User $user, DriverPlatform $platform): int
    {
        if (!$platform->has_wallet) {
            return 0;
        }

        $incoming = (int) MaximWalletTransaction::where('user_id', $user->id)
            ->where('platform_id', $platform->id)
            ->whereIn('type', [
                MaximWalletTransaction::TYPE_TOPUP,
                MaximWalletTransaction::TYPE_REFUND,
            ])
            ->sum('amount');

        $outgoing = (int) MaximWalletTransaction::where('user_id', $user->id)
            ->where('platform_id', $platform->id)
            ->whereIn('type', [
                MaximWalletTransaction::TYPE_EXPENSE,
                MaximWalletTransaction::TYPE_ADJUSTMENT,
            ])
            ->sum('amount');

        return $platform->initial_balance + $incoming - $outgoing;
    }

    /**
     * Total saldo semua platform (backward compatible dengan maxim_wallet_settings).
     */
    public function getCurrentMaximBalance(User $user): int
    {
        // Jika sudah ada driver_platforms, gunakan itu
        if ($user->driverPlatforms()->exists()) {
            $platforms = $user->driverPlatforms()->where('has_wallet', true)->get();
            return $platforms->sum(fn($p) => $this->getPlatformBalance($user, $p));
        }

        // Fallback ke legacy maxim_wallet_settings
        $setting = $user->maximWalletSetting;
        $initialBalance = $setting ? (int) $setting->initial_balance : 0;

        $incoming = (int) MaximWalletTransaction::where('user_id', $user->id)
            ->whereIn('type', [
                MaximWalletTransaction::TYPE_TOPUP,
                MaximWalletTransaction::TYPE_REFUND,
            ])
            ->sum('amount');

        $outgoing = (int) MaximWalletTransaction::where('user_id', $user->id)
            ->whereIn('type', [
                MaximWalletTransaction::TYPE_EXPENSE,
                MaximWalletTransaction::TYPE_ADJUSTMENT,
            ])
            ->sum('amount');

        return $initialBalance + $incoming - $outgoing;
    }

    /**
     * Data harian untuk Bar Chart (N hari terakhir).
     */
    public function getDailyBarChartData(User $user, int $days = 30): array
    {
        $labels = [];
        $incomeData = [];
        $expenseData = [];

        $startDate = Carbon::today()->subDays($days - 1)->startOfDay();
        $endDate = Carbon::today()->endOfDay();

        $incomesByDate = $user->incomeEntries()
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->get()
            ->groupBy(fn($item) => Carbon::parse($item->date)->format('Y-m-d'));

        $expensesByDate = $user->expenses()
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->get()
            ->groupBy(fn($item) => Carbon::parse($item->date)->format('Y-m-d'));

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateKey = $date->format('Y-m-d');
            $labels[] = $date->translatedFormat('d M');

            $incomeData[] = isset($incomesByDate[$dateKey])
                ? (int) $incomesByDate[$dateKey]->sum('total_income')
                : 0;

            $expenseData[] = isset($expensesByDate[$dateKey])
                ? (int) $expensesByDate[$dateKey]->sum('amount')
                : 0;
        }

        return [
            'labels'   => $labels,
            'income'   => $incomeData,
            'expenses' => $expenseData,
        ];
    }

    /**
     * Pengeluaran dikelompokkan berdasarkan kategori.
     */
    public function getExpensesByCategory(User $user, Carbon $startDate, Carbon $endDate): array
    {
        return $user->expenses()
            ->with('category')
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->get()
            ->groupBy('expense_category_id')
            ->map(function ($group) {
                $category = $group->first()->category;
                return [
                    'category' => $category ? $category->name : 'Lainnya',
                    'color'    => $category ? $category->color : '#10B981',
                    'total'    => (int) $group->sum('amount'),
                    'count'    => $group->count(),
                ];
            })
            ->values()
            ->toArray();
    }

    /**
     * Pendapatan dikelompokkan berdasarkan platform (dalam rentang tanggal).
     */
    public function getIncomeByPlatform(User $user, Carbon $startDate, Carbon $endDate): array
    {
        return $user->incomeEntries()
            ->with('platform')
            ->whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('date', '<=', $endDate->format('Y-m-d'))
            ->get()
            ->groupBy(fn($item) => $item->platform_id ?? 0)
            ->map(function ($group) {
                $platform = $group->first()->platform;
                return [
                    'platform' => $platform ? $platform->name : 'Umum',
                    'color'    => $platform ? $platform->color : '#10B981',
                    'total'    => (int) $group->sum('total_income'),
                    'orders'   => (int) $group->sum('total_orders'),
                ];
            })
            ->values()
            ->toArray();
    }
}
