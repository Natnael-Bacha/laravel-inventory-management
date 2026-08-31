<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\ItemStock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemStockManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocks_unauthenticated_users_from_the_crud_routes(): void
    {
        $stock = ItemStock::factory()->create();

        $this->get(route('itemstock.index'))->assertRedirect(route('login'));
        $this->put(route('itemstock.update', $stock))->assertRedirect(route('login'));
        $this->delete(route('itemstock.destroy', $stock))->assertRedirect(route('login'));
    }

    public function test_blocks_finance_users_from_the_crud_routes(): void
    {
        $user = User::factory()->finance()->create();
        $stock = ItemStock::factory()->create();

        $this->actingAs($user)->get(route('itemstock.index'))->assertForbidden();
        $this->actingAs($user)->put(route('itemstock.update', $stock), $this->validPayload())->assertForbidden();
        $this->actingAs($user)->delete(route('itemstock.destroy', $stock), ['password' => 'password'])->assertForbidden();
    }

    public function test_admin_can_view_the_index_page(): void
    {
        $admin = User::factory()->admin()->create();
        $stock = ItemStock::factory()->create();

        $this->actingAs($admin)
            ->get(route('itemstock.index'))
            ->assertOk()
            ->assertSee($stock->item->name)
            ->assertSee($stock->qr_code);
    }

    public function test_admin_can_update_a_stock_unit(): void
    {
        $admin = User::factory()->admin()->create();
        $stock = ItemStock::factory()->create();
        $newItem = Item::factory()->create();

        $this->actingAs($admin)
            ->put(route('itemstock.update', $stock), $this->validPayload([
                'item_id' => $newItem->id,
                'qr_code' => 'UPDATED-CODE',
                'amount' => 7,
                'unit_cost' => 20.00,
                'status' => 'sold_out',
            ]))
            ->assertRedirect(route('itemstock.index'))
            ->assertSessionHas('toast');

        $this->assertDatabaseHas('item_stock', [
            'id' => $stock->id,
            'item_id' => $newItem->id,
            'qr_code' => 'UPDATED-CODE',
            'amount' => 7.00,
            'unit_cost' => 20.00,
            'status' => 'sold_out',
        ]);
    }

    public function test_update_requires_a_unique_qr_code(): void
    {
        $admin = User::factory()->admin()->create();
        $stock = ItemStock::factory()->create();
        $other = ItemStock::factory()->create();

        $this->actingAs($admin)
            ->put(route('itemstock.update', $stock), $this->validPayload(['qr_code' => $other->qr_code]))
            ->assertSessionHasErrors(['qr_code']);
    }

    public function test_update_allows_keeping_the_same_qr_code(): void
    {
        $admin = User::factory()->admin()->create();
        $stock = ItemStock::factory()->create();

        $this->actingAs($admin)
            ->put(route('itemstock.update', $stock), $this->validPayload(['qr_code' => (string) $stock->qr_code]))
            ->assertRedirect(route('itemstock.index'))
            ->assertSessionHas('toast');
    }

    public function test_admin_can_delete_a_stock_unit_with_the_correct_password(): void
    {
        $admin = User::factory()->admin()->create();
        $stock = ItemStock::factory()->create();

        $this->actingAs($admin)
            ->delete(route('itemstock.destroy', $stock), ['password' => 'password'])
            ->assertRedirect(route('itemstock.index'))
            ->assertSessionHas('toast');

        $this->assertDatabaseMissing('item_stock', ['id' => $stock->id]);
    }

    public function test_delete_requires_the_current_users_password(): void
    {
        $admin = User::factory()->admin()->create();
        $stock = ItemStock::factory()->create();

        $this->actingAs($admin)
            ->delete(route('itemstock.destroy', $stock), ['password' => 'wrong-password'])
            ->assertSessionHas('toast');

        $this->assertDatabaseHas('item_stock', ['id' => $stock->id]);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'item_id' => Item::factory()->create()->id,
            'qr_code' => 'STK-'.rand(1000, 9999),
            'amount' => 10,
            'unit_cost' => 10.00,
            'status' => 'in_stock',
        ], $overrides);
    }
}