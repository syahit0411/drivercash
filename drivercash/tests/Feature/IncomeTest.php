<?php

namespace Tests\Feature;

use App\Models\IncomeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncomeTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_income_index_screen_can_be_rendered(): void
    {
        $response = $this->actingAs($this->user)->get(route('incomes.index'));
        $response->assertStatus(200);
        $response->assertSee('Pendapatan Harian');
    }

    public function test_user_can_create_income_entry(): void
    {
        $response = $this->actingAs($this->user)->post(route('incomes.store'), [
            'date' => '2026-11-18',
            'total_income' => 250000,
            'total_orders' => 15,
            'notes' => 'Narik dari jam 07:00 sampai 17:00',
        ]);

        $response->assertRedirect(route('incomes.index'));
        $this->assertDatabaseHas('income_entries', [
            'user_id' => $this->user->id,
            'total_income' => 250000,
            'total_orders' => 15,
        ]);
    }

    public function test_user_can_accumulate_income_for_same_date(): void
    {
        // Entri pertama (sesi pagi)
        IncomeEntry::create([
            'user_id' => $this->user->id,
            'date' => '2026-11-18',
            'total_income' => 100000,
            'total_orders' => 8,
            'notes' => 'Sesi pagi',
        ]);

        // Entri kedua (sesi malam) dengan mode accumulate
        $response = $this->actingAs($this->user)->post(route('incomes.store'), [
            'date' => '2026-11-18',
            'total_income' => 150000,
            'total_orders' => 10,
            'notes' => 'Sesi malam',
            'mode' => 'accumulate',
        ]);

        $response->assertRedirect(route('incomes.index'));

        // Cek bahwa hanya ada 1 record unik per tanggal untuk user tersebut
        $this->assertEquals(1, IncomeEntry::where('user_id', $this->user->id)->count());

        // Cek akumulasi nominal dan order
        $this->assertDatabaseHas('income_entries', [
            'user_id' => $this->user->id,
            'total_income' => 250000,
            'total_orders' => 18,
        ]);
    }

    public function test_user_can_update_income_entry(): void
    {
        $income = IncomeEntry::create([
            'user_id' => $this->user->id,
            'date' => '2026-11-18',
            'total_income' => 100000,
            'total_orders' => 5,
            'notes' => 'Awal',
        ]);

        $response = $this->actingAs($this->user)->put(route('incomes.update', $income), [
            'date' => '2026-11-18',
            'total_income' => 180000,
            'total_orders' => 11,
            'notes' => 'Revisi',
        ]);

        $response->assertRedirect(route('incomes.index'));
        $this->assertDatabaseHas('income_entries', [
            'id' => $income->id,
            'total_income' => 180000,
            'total_orders' => 11,
            'notes' => 'Revisi',
        ]);
    }

    public function test_user_can_delete_income_entry(): void
    {
        $income = IncomeEntry::create([
            'user_id' => $this->user->id,
            'date' => '2026-11-18',
            'total_income' => 100000,
            'total_orders' => 5,
        ]);

        $response = $this->actingAs($this->user)->delete(route('incomes.destroy', $income));
        $response->assertRedirect(route('incomes.index'));
        $this->assertDatabaseMissing('income_entries', ['id' => $income->id]);
    }

    public function test_user_cannot_access_other_users_income(): void
    {
        $otherUser = User::factory()->create();
        $otherIncome = IncomeEntry::create([
            'user_id' => $otherUser->id,
            'date' => '2026-11-18',
            'total_income' => 200000,
            'total_orders' => 10,
        ]);

        $response = $this->actingAs($this->user)->get(route('incomes.edit', $otherIncome));
        $response->assertStatus(403);
    }
}
