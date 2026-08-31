<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemStockRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocks_unauthenticated_users_from_the_register_routes(): void
    {
        $this->get(route('itemstock.register'))->assertRedirect(route('login'));
        $this->post(route('itemstock.store'))->assertRedirect(route('login'));
    }

    public function test_blocks_finance_users_from_registering_stock(): void
    {
        $user = User::factory()->finance()->create();

        $this->actingAs($user)->get(route('itemstock.register'))->assertForbidden();
        $this->actingAs($user)->post(route('itemstock.store'), $this->validPayload())->assertForbidden();
    }

    public function test_admin_can_view_the_register_page(): void
    {
        $admin = User::factory()->admin()->create();
        $item = Item::factory()->create();

        $this->actingAs($admin)
            ->get(route('itemstock.register'))
            ->assertOk()
            ->assertSee('Register Item Stock')
            ->assertSee('Register Item')
            ->assertSee($item->name);
    }

    public function test_admin_can_register_item_stock(): void
    {
        $admin = User::factory()->admin()->create();
        $item = Item::factory()->create();

        $response = $this->actingAs($admin)->post(route('itemstock.store'), $this->validPayload([
            'item_id' => $item->id,
            'qr_code' => 'STK-1000',
            'amount' => 5,
            'unit_cost' => 15.00,
        ]));

        $response->assertSessionHas('toast');
        $this->assertDatabaseHas('item_stock', [
            'item_id' => $item->id,
            'qr_code' => 'STK-1000',
            'amount' => 5.00,
            'unit_cost' => 15.00,
        ]);
    }

    public function test_registering_stock_assigns_the_qr_to_the_item(): void
    {
        $admin = User::factory()->admin()->create();
        $item = Item::factory()->create();
        $qrCode = QrCode::create([
            'code' => 'QR-REG-1',
            'token' => 'reg-token-1',
            'status' => QrCode::STATUS_UNUSED,
        ]);

        $this->actingAs($admin)->post(route('itemstock.store'), $this->validPayload([
            'item_id' => $item->id,
            'qr_code' => url("qr-codes/{$qrCode->token}"),
        ]));

        $this->assertDatabaseHas('qr_codes', [
            'id' => $qrCode->id,
            'status' => QrCode::STATUS_ASSIGNED,
            'product_id' => $item->id,
        ]);
    }

    public function test_validation_requires_item_qr_amount_and_unit_cost(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('itemstock.store'), [])
            ->assertSessionHasErrors(['item_id', 'qr_code', 'amount', 'unit_cost']);
    }

    public function test_amount_must_be_at_least_one(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('itemstock.store'), $this->validPayload(['amount' => 0]))
            ->assertSessionHasErrors(['amount']);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'item_id' => Item::factory()->create()->id,
            'qr_code' => 'STK-'.rand(1000, 9999),
            'amount' => 10,
            'unit_cost' => 10.00,
        ], $overrides);
    }
}
