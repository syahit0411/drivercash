<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\IncomeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_reports_screen_can_be_rendered(): void
    {
        $response = $this->actingAs($this->user)->get(route('reports.index'));
        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan');
    }

    public function test_reports_calculates_profit_correctly(): void
    {
        $cat = ExpenseCategory::create(['user_id' => $this->user->id, 'name' => 'Bensin']);

        // Pendapatan: 300.000
        IncomeEntry::create([
            'user_id' => $this->user->id,
            'date' => now()->format('Y-m-d'),
            'total_income' => 300000,
            'total_orders' => 15,
        ]);

        // Pengeluaran: 50.000
        Expense::create([
            'user_id' => $this->user->id,
            'expense_category_id' => $cat->id,
            'date' => now()->format('Y-m-d'),
            'amount' => 50000,
            'payment_method' => 'cash',
        ]);

        $response = $this->actingAs($this->user)->get(route('reports.index', [
            'start_date' => now()->startOfMonth()->format('Y-m-d'),
            'end_date' => now()->endOfMonth()->format('Y-m-d'),
        ]));

        $response->assertStatus(200);
        // Profit harus 250.000
        $response->assertSee('250.000');
    }

    public function test_reports_can_be_exported_to_csv(): void
    {
        IncomeEntry::create([
            'user_id' => $this->user->id,
            'date' => now()->format('Y-m-d'),
            'total_income' => 200000,
            'total_orders' => 10,
        ]);

        $response = $this->actingAs($this->user)->get(route('reports.index', [
            'export' => 'csv',
            'start_date' => now()->startOfMonth()->format('Y-m-d'),
            'end_date' => now()->endOfMonth()->format('Y-m-d'),
        ]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}

