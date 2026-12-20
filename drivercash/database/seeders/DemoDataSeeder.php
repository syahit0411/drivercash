<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\IncomeEntry;
use App\Models\MaximWalletSetting;
use App\Models\MaximWalletTransaction;
use App\Models\MoneyAllocation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        /** @var User $user */
        $user = User::firstOrCreate(
            ['email' => 'driver@drivercash.test'],
            [
                'name' => 'Driver Maxim',
                'password' => Hash::make('password'),
            ]
        );

        $user->update(['name' => 'Driver Maxim']);

        // Bersihkan data lama
        IncomeEntry::where('user_id', $user->id)->delete();
        Expense::where('user_id', $user->id)->delete();
        MaximWalletTransaction::where('user_id', $user->id)->delete();
        MoneyAllocation::where('user_id', $user->id)->delete();
        ExpenseCategory::where('user_id', $user->id)->delete();

        // 1. Kategori Pengeluaran
        $catBensin = ExpenseCategory::create([
            'user_id' => $user->id,
            'name' => 'Bensin',
            'color' => '#10B981',
            'icon' => 'fuel',
        ]);

        $catMakan = ExpenseCategory::create([
            'user_id' => $user->id,
            'name' => 'Makan',
            'color' => '#F59E0B',
            'icon' => 'utensils',
        ]);

        $catFokus = ExpenseCategory::create([
            'user_id' => $user->id,
            'name' => 'Program Fokus',
            'color' => '#3B82F6',
            'icon' => 'target',
        ]);

        $catTurbo = ExpenseCategory::create([
            'user_id' => $user->id,
            'name' => 'Turbo',
            'color' => '#EC4899',
            'icon' => 'zap',
        ]);

        // 2. Saldo Maxim Setting (Saldo Awal Rp 100.000)
        MaximWalletSetting::updateOrCreate(
            ['user_id' => $user->id],
            ['initial_balance' => 100000]
        );

        // 3. Alokasi Uang (Total Rp 3.000.000)
        $allocations = [
            ['name' => 'Bensin', 'percentage' => 33.3, 'target' => 1000000, 'current' => 1000000],
            ['name' => 'Saldo Maxim', 'percentage' => 26.7, 'target' => 800000, 'current' => 800000],
            ['name' => 'Tabungan', 'percentage' => 20.0, 'target' => 600000, 'current' => 600000],
            ['name' => 'Dana Darurat', 'percentage' => 13.3, 'target' => 400000, 'current' => 400000],
            ['name' => 'Kebutuhan Pribadi', 'percentage' => 6.7, 'target' => 200000, 'current' => 200000],
        ];

        foreach ($allocations as $alloc) {
            MoneyAllocation::create([
                'user_id' => $user->id,
                'name' => $alloc['name'],
                'percentage' => $alloc['percentage'],
                'target_amount' => $alloc['target'],
                'current_amount' => $alloc['current'],
                'notes' => 'Alokasi rutin bulanan',
            ]);
        }

        // 4. Saldo Maxim Top-Up (Total Masuk = Rp 500.000)
        MaximWalletTransaction::create([
            'user_id' => $user->id,
            'date' => '2026-11-03',
            'type' => MaximWalletTransaction::TYPE_TOPUP,
            'amount' => 200000,
            'notes' => 'Top-up driver app',
        ]);

        MaximWalletTransaction::create([
            'user_id' => $user->id,
            'date' => '2026-11-10',
            'type' => MaximWalletTransaction::TYPE_TOPUP,
            'amount' => 200000,
            'notes' => 'Top-up driver app',
        ]);

        MaximWalletTransaction::create([
            'user_id' => $user->id,
            'date' => '2026-11-16',
            'type' => MaximWalletTransaction::TYPE_TOPUP,
            'amount' => 100000,
            'notes' => 'Top-up driver app (ID: 123456)',
        ]);

        // 5. Data Pendapatan Bulan Ini (November 2026)
        $novIncomes = [
            1  => ['income' => 490000, 'orders' => 17, 'notes' => 'Awal bulan ramai'],
            2  => ['income' => 520000, 'orders' => 19, 'notes' => 'Target tercapai'],
            3  => ['income' => 480000, 'orders' => 17, 'notes' => 'Lancar siang sore'],
            4  => ['income' => 510000, 'orders' => 18, 'notes' => 'Orderan kantor melimpah'],
            5  => ['income' => 470000, 'orders' => 17, 'notes' => 'Hujan rintik sore'],
            6  => ['income' => 530000, 'orders' => 19, 'notes' => 'Malam minggu ramai'],
            7  => ['income' => 500000, 'orders' => 18, 'notes' => 'Minggu santai tapi ramai'],
            8  => ['income' => 490000, 'orders' => 17, 'notes' => 'Senin pagi padat'],
            9  => ['income' => 485000, 'orders' => 17, 'notes' => 'Normal lancar'],
            10 => ['income' => 540000, 'orders' => 19, 'notes' => 'Bonus orderan jauh'],
            11 => ['income' => 480000, 'orders' => 17, 'notes' => 'Jam sibuk optimal'],
            12 => ['income' => 510000, 'orders' => 18, 'notes' => 'Orderan mall'],
            13 => ['income' => 470000, 'orders' => 17, 'notes' => 'Jumat berkah'],
            14 => ['income' => 520000, 'orders' => 19, 'notes' => 'Sabtu malam gacor'],
            15 => ['income' => 200000, 'orders' => 6,  'notes' => 'Sepi'],
            16 => ['income' => 275000, 'orders' => 9,  'notes' => 'Lumayan'],
            17 => ['income' => 250000, 'orders' => 8,  'notes' => 'Ramai'],
        ];

        $curSum = 0;
        $curOrders = 0;
        for ($d = 1; $d <= 16; $d++) {
            $curSum += $novIncomes[$d]['income'];
            $curOrders += $novIncomes[$d]['orders'];
        }
        $novIncomes[17] = [
            'income' => 8425000 - $curSum,
            'orders' => 300 - $curOrders,
            'notes' => 'Orderan lumayan lancar',
        ];

        $novIncomes[18] = [
            'income' => 325000,
            'orders' => 12,
            'notes' => 'Hari yang lumayan',
        ];

        foreach ($novIncomes as $day => $inc) {
            IncomeEntry::create([
                'user_id' => $user->id,
                'date' => sprintf('2026-11-%02d', $day),
                'total_income' => $inc['income'],
                'total_orders' => $inc['orders'],
                'notes' => $inc['notes'],
            ]);
        }

        // Data Pendapatan Oktober untuk grafik 30 hari
        $octDays = [
            20 => ['income' => 280000, 'orders' => 10],
            21 => ['income' => 310000, 'orders' => 11],
            22 => ['income' => 290000, 'orders' => 10],
            23 => ['income' => 350000, 'orders' => 13],
            24 => ['income' => 300000, 'orders' => 11],
            25 => ['income' => 320000, 'orders' => 12],
            26 => ['income' => 340000, 'orders' => 13],
            27 => ['income' => 270000, 'orders' => 9],
            28 => ['income' => 300000, 'orders' => 11],
            29 => ['income' => 315000, 'orders' => 11],
            30 => ['income' => 360000, 'orders' => 13],
            31 => ['income' => 330000, 'orders' => 12],
        ];

        foreach ($octDays as $day => $oct) {
            IncomeEntry::create([
                'user_id' => $user->id,
                'date' => sprintf('2026-10-%02d', $day),
                'total_income' => $oct['income'],
                'total_orders' => $oct['orders'],
                'notes' => 'Rekap harian',
            ]);
        }

        // 6. Pengeluaran
        $txFokusToday = MaximWalletTransaction::create([
            'user_id' => $user->id,
            'date' => '2026-11-18',
            'type' => MaximWalletTransaction::TYPE_EXPENSE,
            'amount' => 10000,
            'notes' => 'Pengeluaran: Program Fokus',
        ]);

        $txTurboToday = MaximWalletTransaction::create([
            'user_id' => $user->id,
            'date' => '2026-11-18',
            'type' => MaximWalletTransaction::TYPE_EXPENSE,
            'amount' => 10000,
            'notes' => 'Pengeluaran: Turbo',
        ]);

        Expense::create([
            'user_id' => $user->id,
            'expense_category_id' => $catBensin->id,
            'date' => '2026-11-18',
            'amount' => 50000,
            'payment_method' => 'cash',
            'notes' => 'Isi penuh',
        ]);

        Expense::create([
            'user_id' => $user->id,
            'expense_category_id' => $catMakan->id,
            'date' => '2026-11-18',
            'amount' => 25000,
            'payment_method' => 'cash',
            'notes' => 'Makan siang',
        ]);

        Expense::create([
            'user_id' => $user->id,
            'expense_category_id' => $catFokus->id,
            'date' => '2026-11-18',
            'amount' => 10000,
            'payment_method' => 'saldo_maxim',
            'wallet_transaction_id' => $txFokusToday->id,
            'notes' => 'Fokus',
        ]);

        Expense::create([
            'user_id' => $user->id,
            'expense_category_id' => $catTurbo->id,
            'date' => '2026-11-18',
            'amount' => 10000,
            'payment_method' => 'saldo_maxim',
            'wallet_transaction_id' => $txTurboToday->id,
            'notes' => 'Turbo',
        ]);

        $pastExpenses = [
            ['day' => 1, 'cat' => $catBensin, 'amount' => 50000, 'method' => 'cash', 'notes' => 'Bensin pagi'],
            ['day' => 1, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan siang'],
            ['day' => 1, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus jam kantor'],

            ['day' => 2, 'cat' => $catBensin, 'amount' => 45000, 'method' => 'cash', 'notes' => 'Bensin pertalite'],
            ['day' => 2, 'cat' => $catMakan,  'amount' => 30000, 'method' => 'cash', 'notes' => 'Makan siang & es kelapa'],
            ['day' => 2, 'cat' => $catTurbo,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Turbo order malam'],

            ['day' => 3, 'cat' => $catBensin, 'amount' => 40000, 'method' => 'cash', 'notes' => 'Bensin'],
            ['day' => 3, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan padang'],
            ['day' => 3, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus'],

            ['day' => 4, 'cat' => $catBensin, 'amount' => 50000, 'method' => 'cash', 'notes' => 'Bensin full'],
            ['day' => 4, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 4, 'cat' => $catTurbo,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Turbo'],

            ['day' => 5, 'cat' => $catBensin, 'amount' => 45000, 'method' => 'cash', 'notes' => 'Bensin'],
            ['day' => 5, 'cat' => $catMakan,  'amount' => 20000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 5, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus'],

            ['day' => 6, 'cat' => $catBensin, 'amount' => 50000, 'method' => 'cash', 'notes' => 'Bensin sabtu'],
            ['day' => 6, 'cat' => $catMakan,  'amount' => 35000, 'method' => 'cash', 'notes' => 'Makan siang & malam'],
            ['day' => 6, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus sore'],
            ['day' => 6, 'cat' => $catTurbo,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Turbo malam minggu'],

            ['day' => 7, 'cat' => $catBensin, 'amount' => 40000, 'method' => 'cash', 'notes' => 'Bensin minggu'],
            ['day' => 7, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 7, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus'],

            ['day' => 8, 'cat' => $catBensin, 'amount' => 50000, 'method' => 'cash', 'notes' => 'Bensin senin'],
            ['day' => 8, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 8, 'cat' => $catTurbo,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Turbo'],

            ['day' => 9, 'cat' => $catBensin, 'amount' => 45000, 'method' => 'cash', 'notes' => 'Bensin'],
            ['day' => 9, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 9, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus'],

            ['day' => 10, 'cat' => $catBensin, 'amount' => 55000, 'method' => 'cash', 'notes' => 'Bensin'],
            ['day' => 10, 'cat' => $catMakan,  'amount' => 30000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 10, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus'],
            ['day' => 10, 'cat' => $catTurbo,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Turbo'],

            ['day' => 11, 'cat' => $catBensin, 'amount' => 45000, 'method' => 'cash', 'notes' => 'Bensin'],
            ['day' => 11, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 11, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus'],

            ['day' => 12, 'cat' => $catBensin, 'amount' => 50000, 'method' => 'cash', 'notes' => 'Bensin'],
            ['day' => 12, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 12, 'cat' => $catTurbo,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Turbo'],

            ['day' => 13, 'cat' => $catBensin, 'amount' => 40000, 'method' => 'cash', 'notes' => 'Bensin jumat'],
            ['day' => 13, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 13, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus'],

            ['day' => 14, 'cat' => $catBensin, 'amount' => 50000, 'method' => 'cash', 'notes' => 'Bensin'],
            ['day' => 14, 'cat' => $catMakan,  'amount' => 30000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 14, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus'],
            ['day' => 14, 'cat' => $catTurbo,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Turbo'],

            ['day' => 15, 'cat' => $catBensin, 'amount' => 40000, 'method' => 'cash', 'notes' => 'Bensin'],
            ['day' => 15, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 15, 'cat' => $catFokus,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Fokus'],

            ['day' => 16, 'cat' => $catBensin, 'amount' => 45000, 'method' => 'cash', 'notes' => 'Bensin'],
            ['day' => 16, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan'],
            ['day' => 16, 'cat' => $catTurbo,  'amount' => 25000, 'method' => 'saldo_maxim', 'notes' => 'Turbo'],

            ['day' => 17, 'cat' => $catBensin, 'amount' => 40000, 'method' => 'cash', 'notes' => 'Isi setengah'],
            ['day' => 17, 'cat' => $catMakan,  'amount' => 25000, 'method' => 'cash', 'notes' => 'Makan siang'],
            ['day' => 17, 'cat' => $catFokus,  'amount' => 15000, 'method' => 'saldo_maxim', 'notes' => 'Fokus jam malam'],

            ['day' => 17, 'cat' => $catTurbo,  'amount' => 15000, 'method' => 'saldo_maxim', 'notes' => 'Turbo'],
            ['day' => 16, 'cat' => $catBensin, 'amount' => 30000, 'method' => 'cash', 'notes' => 'Bensin tambahan'],
        ];

        if (count($pastExpenses) > 54) {
            $pastExpenses = array_slice($pastExpenses, 0, 54);
        }
        while (count($pastExpenses) < 54) {
            $pastExpenses[] = [
                'day' => 15,
                'cat' => $catMakan,
                'amount' => 10000,
                'method' => 'cash',
                'notes' => 'Kopi',
            ];
        }

        $curExpSum = 0;
        $curSaldoMaxim = 0;
        foreach ($pastExpenses as $pe) {
            $curExpSum += $pe['amount'];
            if ($pe['method'] === 'saldo_maxim') {
                $curSaldoMaxim += $pe['amount'];
            }
        }

        $diffExp = 2355000 - $curExpSum;
        $diffSaldo = 430000 - $curSaldoMaxim;

        foreach ($pastExpenses as &$pe) {
            if ($pe['method'] === 'saldo_maxim') {
                $pe['amount'] += $diffSaldo;
                break;
            }
        }
        unset($pe);

        foreach ($pastExpenses as &$pe) {
            if ($pe['method'] === 'cash') {
                $pe['amount'] += ($diffExp - $diffSaldo);
                break;
            }
        }
        unset($pe);

        foreach ($pastExpenses as $pe) {
            $dateStr = sprintf('2026-11-%02d', $pe['day']);
            $walletTxId = null;

            if ($pe['method'] === 'saldo_maxim') {
                $walletTx = MaximWalletTransaction::create([
                    'user_id' => $user->id,
                    'date' => $dateStr,
                    'type' => MaximWalletTransaction::TYPE_EXPENSE,
                    'amount' => $pe['amount'],
                    'notes' => 'Pengeluaran: ' . $pe['cat']->name,
                ]);
                $walletTxId = $walletTx->id;
            }

            Expense::create([
                'user_id' => $user->id,
                'expense_category_id' => $pe['cat']->id,
                'date' => $dateStr,
                'amount' => $pe['amount'],
                'payment_method' => $pe['method'],
                'wallet_transaction_id' => $walletTxId,
                'notes' => $pe['notes'],
            ]);
        }

        // 7. Pengeluaran Oktober
        foreach ($octDays as $day => $dummy) {
            Expense::create([
                'user_id' => $user->id,
                'expense_category_id' => $catBensin->id,
                'date' => sprintf('2026-10-%02d', $day),
                'amount' => 45000,
                'payment_method' => 'cash',
                'notes' => 'Bensin',
            ]);
            Expense::create([
                'user_id' => $user->id,
                'expense_category_id' => $catMakan->id,
                'date' => sprintf('2026-10-%02d', $day),
                'amount' => 25000,
                'payment_method' => 'cash',
                'notes' => 'Makan',
            ]);
        }
    }
}

