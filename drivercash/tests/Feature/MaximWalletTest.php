<?php

namespace Tests\Feature;

use App\Models\MaximWalletSetting;
use App\Models\MaximWalletTransaction;
use App\Models\User;
use App\Services\FinanceCalculationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaximWalletTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected FinanceCalculationService $financeService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->financeService = app(FinanceCalculationService::class);
    }

    public function test_wallet_screen_can_be_rendered(): void
    {
        $response = $this->actingAs($this->user)->get(route('maxim-wallet.index'));
        $response->assertStatus(200);
        $response->assertSee('Saldo Aplikasi');
        $response->assertSee('Isi Saldo');
        $response->assertSee('Catat Pemakaian');
        $response->assertSee('Transaksi Lainnya');
        $response->assertSee('Pengembalian Saldo');
        $response->assertSee('Koreksi Saldo');
        $response->assertSee('Saldo Terpakai');
    }

    public function test_user_can_set_initial_balance(): void
    {
        $response = $this->actingAs($this->user)->post(route('maxim-wallet.initial-balance'), [
            'initial_balance' => 75000,
        ]);

        $response->assertRedirect(route('maxim-wallet.index'));
        $this->assertDatabaseHas('maxim_wallet_settings', [
            'user_id' => $this->user->id,
            'initial_balance' => 75000,
        ]);
        $this->assertEquals(75000, $this->financeService->getCurrentMaximBalance($this->user));
    }

    public function test_user_can_topup_and_balance_increases(): void
    {
        MaximWalletSetting::create(['user_id' => $this->user->id, 'initial_balance' => 20000]);

        $response = $this->actingAs($this->user)->post(route('maxim-wallet.store'), [
            'date' => '2026-11-18',
            'type' => 'topup',
            'amount' => 50000,
            'notes' => 'Topup via BCA',
        ]);

        $response->assertRedirect(route('maxim-wallet.index'));
        // Saldo akhir = 20000 + 50000 = 70000
        $this->assertEquals(70000, $this->financeService->getCurrentMaximBalance($this->user));
    }

    public function test_balance_calculates_all_transaction_types(): void
    {
        MaximWalletSetting::create(['user_id' => $this->user->id, 'initial_balance' => 100000]);

        // Topup: +50000
        MaximWalletTransaction::create([
            'user_id' => $this->user->id,
            'date' => '2026-11-18',
            'type' => MaximWalletTransaction::TYPE_TOPUP,
            'amount' => 50000,
        ]);

        // Expense: -30000
        MaximWalletTransaction::create([
            'user_id' => $this->user->id,
            'date' => '2026-11-18',
            'type' => MaximWalletTransaction::TYPE_EXPENSE,
            'amount' => 30000,
        ]);

        // Refund: +15000
        MaximWalletTransaction::create([
            'user_id' => $this->user->id,
            'date' => '2026-11-18',
            'type' => MaximWalletTransaction::TYPE_REFUND,
            'amount' => 15000,
        ]);

        // Expected: 100000 + 50000 - 30000 + 15000 = 135000
        $this->assertEquals(135000, $this->financeService->getCurrentMaximBalance($this->user));
    }

    public function test_user_can_delete_wallet_transaction(): void
    {
        $tx = MaximWalletTransaction::create([
            'user_id' => $this->user->id,
            'date' => '2026-11-18',
            'type' => 'topup',
            'amount' => 50000,
        ]);

        $response = $this->actingAs($this->user)->delete(route('maxim-wallet.destroy', $tx));
        $response->assertRedirect(route('maxim-wallet.index'));
        $this->assertDatabaseMissing('maxim_wallet_transactions', ['id' => $tx->id]);
    }
}

