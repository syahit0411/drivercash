<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\MaximWalletTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected ExpenseCategory $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->category = ExpenseCategory::create([
            'user_id' => $this->user->id,
            'name' => 'Bensin',
            'color' => '#10B981',
        ]);
    }

    public function test_expense_index_screen_can_be_rendered(): void
    {
        $response = $this->actingAs($this->user)->get(route('expenses.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengeluaran Operasional');
    }

    public function test_user_can_create_expense_with_cash(): void
    {
        $response = $this->actingAs($this->user)->post(route('expenses.store'), [
            'date' => '2026-11-18',
            'expense_category_id' => $this->category->id,
            'amount' => 35000,
            'payment_method' => 'cash',
            'notes' => 'Pertalite',
        ]);

        $response->assertRedirect(route('expenses.index'));
        $this->assertDatabaseHas('expenses', [
            'user_id' => $this->user->id,
            'amount' => 35000,
            'payment_method' => 'cash',
            'wallet_transaction_id' => null,
        ]);
    }

    public function test_user_can_create_expense_with_saldo_maxim_and_sync_wallet(): void
    {
        $response = $this->actingAs($this->user)->post(route('expenses.store'), [
            'date' => '2026-11-18',
            'expense_category_id' => $this->category->id,
            'amount' => 50000,
            'payment_method' => 'saldo_maxim',
            'notes' => 'Beli Program Fokus',
        ]);

        $response->assertRedirect(route('expenses.index'));

        // Cek bahwa transaksi wallet otomatis dibuat
        $this->assertDatabaseHas('maxim_wallet_transactions', [
            'user_id' => $this->user->id,
            'type' => MaximWalletTransaction::TYPE_EXPENSE,
            'amount' => 50000,
        ]);

        $walletTx = MaximWalletTransaction::where('user_id', $this->user->id)->first();

        // Cek bahwa expense terhubung ke wallet_transaction_id
        $this->assertDatabaseHas('expenses', [
            'user_id' => $this->user->id,
            'amount' => 50000,
            'payment_method' => 'saldo_maxim',
            'wallet_transaction_id' => $walletTx->id,
        ]);
    }

    public function test_deleting_expense_also_deletes_linked_wallet_transaction(): void
    {
        $walletTx = MaximWalletTransaction::create([
            'user_id' => $this->user->id,
            'date' => '2026-11-18',
            'type' => MaximWalletTransaction::TYPE_EXPENSE,
            'amount' => 20000,
        ]);

        $expense = Expense::create([
            'user_id' => $this->user->id,
            'expense_category_id' => $this->category->id,
            'date' => '2026-11-18',
            'amount' => 20000,
            'payment_method' => 'saldo_maxim',
            'wallet_transaction_id' => $walletTx->id,
        ]);

        $response = $this->actingAs($this->user)->delete(route('expenses.destroy', $expense));
        $response->assertRedirect(route('expenses.index'));

        $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
        $this->assertDatabaseMissing('maxim_wallet_transactions', ['id' => $walletTx->id]);
    }

    public function test_user_cannot_access_other_users_expense(): void
    {
        $otherUser = User::factory()->create();
        $otherCat = ExpenseCategory::create(['user_id' => $otherUser->id, 'name' => 'Makan']);
        $otherExpense = Expense::create([
            'user_id' => $otherUser->id,
            'expense_category_id' => $otherCat->id,
            'date' => '2026-11-18',
            'amount' => 15000,
            'payment_method' => 'cash',
        ]);

        $response = $this->actingAs($this->user)->get(route('expenses.edit', $otherExpense));
        $response->assertStatus(403);
    }
}

