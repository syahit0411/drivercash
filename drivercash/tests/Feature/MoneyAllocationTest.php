<?php

namespace Tests\Feature;

use App\Models\MoneyAllocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MoneyAllocationTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_allocation_index_screen_can_be_rendered(): void
    {
        $response = $this->actingAs($this->user)->get(route('allocations.index'));
        $response->assertStatus(200);
        $response->assertSee('Alokasi Uang');
    }

    public function test_user_can_create_allocation(): void
    {
        $response = $this->actingAs($this->user)->post(route('allocations.store'), [
            'name' => 'Tabungan Umroh',
            'percentage' => 20.00,
            'target_amount' => 5000000,
        ]);

        $response->assertRedirect(route('allocations.index'));
        $this->assertDatabaseHas('money_allocations', [
            'user_id' => $this->user->id,
            'name' => 'Tabungan Umroh',
            'percentage' => 20.00,
            'target_amount' => 5000000,
        ]);
    }

    public function test_user_can_update_allocation(): void
    {
        $allocation = MoneyAllocation::create([
            'user_id' => $this->user->id,
            'name' => 'Dana Darurat',
            'percentage' => 10.00,
            'target_amount' => 1000000,
            'current_amount' => 250000,
        ]);

        $response = $this->actingAs($this->user)->put(route('allocations.update', $allocation), [
            'name' => 'Dana Darurat Siaga',
            'percentage' => 15.00,
            'target_amount' => 2000000,
            'current_amount' => 500000,
        ]);

        $response->assertRedirect(route('allocations.index'));
        $this->assertDatabaseHas('money_allocations', [
            'id' => $allocation->id,
            'name' => 'Dana Darurat Siaga',
            'percentage' => 15.00,
            'target_amount' => 2000000,
            'current_amount' => 500000,
        ]);
    }

    public function test_user_can_delete_allocation(): void
    {
        $allocation = MoneyAllocation::create([
            'user_id' => $this->user->id,
            'name' => 'Pribadi',
            'percentage' => 10.00,
        ]);

        $response = $this->actingAs($this->user)->delete(route('allocations.destroy', $allocation));
        $response->assertRedirect(route('allocations.index'));
        $this->assertDatabaseMissing('money_allocations', ['id' => $allocation->id]);
    }
}

