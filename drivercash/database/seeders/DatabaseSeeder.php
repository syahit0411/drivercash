<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use App\Models\MaximWalletSetting;
use App\Models\MoneyAllocation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed master data bersih untuk DriverCash.
     */
    public function run(): void
    {
        // 1. Akun Driver Demo / Utama
        /** @var User $user */
        $user = User::firstOrCreate(
            ['email' => 'driver@drivercash.test'],
            [
                'name' => 'Driver Online',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Kategori Pengeluaran Operasional Default
        $defaultCategories = [
            ['name' => 'Bensin', 'color' => '#10B981', 'icon' => 'fuel'],
            ['name' => 'Makan', 'color' => '#F59E0B', 'icon' => 'utensils'],
            ['name' => 'Program Fokus', 'color' => '#3B82F6', 'icon' => 'target'],
            ['name' => 'Turbo', 'color' => '#EC4899', 'icon' => 'zap'],
        ];

        foreach ($defaultCategories as $cat) {
            ExpenseCategory::firstOrCreate(
                ['user_id' => $user->id, 'name' => $cat['name']],
                ['color' => $cat['color'], 'icon' => $cat['icon']]
            );
        }

        // 3. Konfigurasi Saldo Awal Maxim Driver (Default 0)
        MaximWalletSetting::firstOrCreate(
            ['user_id' => $user->id],
            ['initial_balance' => 0]
        );

        // 4. Kategori Alokasi Uang Default
        $defaultAllocations = [
            ['name' => 'Bensin', 'percentage' => 33.3, 'target_amount' => 1000000],
            ['name' => 'Saldo Maxim', 'percentage' => 26.7, 'target_amount' => 800000],
            ['name' => 'Tabungan', 'percentage' => 20.0, 'target_amount' => 600000],
            ['name' => 'Dana Darurat', 'percentage' => 13.3, 'target_amount' => 400000],
            ['name' => 'Kebutuhan Pribadi', 'percentage' => 6.7, 'target_amount' => 200000],
        ];

        foreach ($defaultAllocations as $alloc) {
            $user->moneyAllocations()->firstOrCreate(
                ['user_id' => $user->id, 'name' => $alloc['name']],
                [
                    'percentage' => $alloc['percentage'],
                    'target_amount' => $alloc['target_amount'],
                    'current_amount' => 0,
                    'notes' => 'Pos alokasi keuangan driver',
                ]
            );
        }
    }
}
