<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\ItemStock;
use App\Models\ItemStockCheckout;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocks_unauthenticated_users_from_checkout_routes(): void
    {
        $this->get(route('checkout.create'))->assertRedirect(route('login'));
        $this->get(route('checkout.lookup'))->assertRedirect(route('login'));
        $this->post(route('checkout.approve'))->assertRedirect(route('login'));
    }

    public function test_blocks_finance_users_from_checking_out(): void
    {
        $user = User::factory()->finance()->create();
        $stock = ItemStock::factory()->create();

        $this->actingAs($user)->get(route('checkout.create'))->assertForbidden();
        $this->actingAs($user)->get(route('checkout.lookup', ['qr' => 'anything']))->assertForbidden();
        $this->actingAs($user)->post(route('checkout.approve'), ['item_stock_id' => $stock->id])->assertForbidden();
    }

    public function test_admin_can_view_the_checkout_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('Checkout Stock');
    }

    public function test_admin_can_look_up_stock_from_a_full_qr_url(): void
    {
        $admin = User::factory()->admin()->create();
        $item = Item::factory()->create(['unit' => 'Liter']);
        $qrCode = QrCode::create(['code' => 'QR-123', 'token' => 'tok123', 'status' => QrCode::STATUS_ASSIGNED]);
        $stock = ItemStock::factory()->create([
            'item_id' => $item->id,
            'qr_code' => "http://localhost/qr-codes/{$qrCode->token}",
            'status' => 'in_stock',
        ]);

        $this->actingAs($admin)
            ->getJson(route('checkout.lookup', ['qr' => "http://localhost/qr-codes/{$qrCode->token}"]))
            ->assertOk()
            ->assertJson([
                'item_stock_id' => $stock->id,
                'qr_code_id' => $qrCode->id,
                'status' => 'in_stock',
                'item' => ['name' => $item->name, 'unit' => 'Liter'],
            ]);
    }

    public function test_lookup_returns_404_for_unknown_qr(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->getJson(route('checkout.lookup', ['qr' => 'unknown-token']))
            ->assertNotFound();
    }

    public function test_admin_approves_checkout_and_marks_stock_sold_out(): void
    {
        $admin = User::factory()->admin()->create();
        $item = Item::factory()->create();
        $stock = ItemStock::factory()->create([
            'item_id' => $item->id,
            'qr_code' => 'STK-CHECKOUT-1',
            'status' => 'in_stock',
        ]);

        $this->actingAs($admin)
            ->post(route('checkout.approve'), [
                'item_stock_id' => $stock->id,
                'checkout_date' => '2026-08-28',
                'notes' => 'Sent to production',
            ])
            ->assertSessionHas('toast')
            ->assertRedirect();

        $this->assertDatabaseHas('stock_checkouts', [
            'item_stock_id' => $stock->id,
            'approved_by' => $admin->id,
            'notes' => 'Sent to production',
        ]);
        $this->assertDatabaseHas('item_stock', [
            'id' => $stock->id,
            'status' => 'sold_out',
        ]);
        $this->assertSame(1, ItemStockCheckout::where('item_stock_id', $stock->id)->count());
    }

    public function test_checkout_retires_the_linked_qr_code(): void
    {
        $admin = User::factory()->admin()->create();
        $item = Item::factory()->create();
        $qrCode = QrCode::create([
            'code' => 'QR-CHECKOUT-9',
            'token' => 'checkout-token-9',
            'status' => QrCode::STATUS_ASSIGNED,
            'product_id' => $item->id,
        ]);
        $stock = ItemStock::factory()->create([
            'item_id' => $item->id,
            'qr_code' => "http://localhost/qr-codes/{$qrCode->token}",
            'status' => 'in_stock',
        ]);

        $this->actingAs($admin)
            ->post(route('checkout.approve'), [
                'item_stock_id' => $stock->id,
                'qr_code_id' => $qrCode->id,
            ])
            ->assertSessionHas('toast')
            ->assertRedirect();

        $this->assertDatabaseHas('stock_checkouts', [
            'item_stock_id' => $stock->id,
            'qr_code_id' => $qrCode->id,
        ]);
        $this->assertDatabaseHas('item_stock', ['id' => $stock->id, 'status' => 'sold_out']);
        $this->assertDatabaseHas('qr_codes', ['id' => $qrCode->id, 'status' => QrCode::STATUS_RETIRED]);
    }

    public function test_cannot_approve_checkout_for_already_sold_out_stock(): void
    {
        $admin = User::factory()->admin()->create();
        $stock = ItemStock::factory()->create(['status' => 'sold_out']);

        $this->actingAs($admin)
            ->post(route('checkout.approve'), ['item_stock_id' => $stock->id])
            ->assertSessionHas('toast')
            ->assertRedirect();

        $this->assertDatabaseMissing('stock_checkouts', ['item_stock_id' => $stock->id]);
        $this->assertSame('sold_out', $stock->fresh()->status);
    }
}
