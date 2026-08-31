<?php

namespace Tests\Feature;

use App\Models\ItemCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocks_unauthenticated_users_from_the_register_routes(): void
    {
        $this->get(route('items.register'))->assertRedirect(route('login'));
        $this->post(route('items.store'))->assertRedirect(route('login'));
    }

    public function test_blocks_finance_users_from_registering_items(): void
    {
        $user = User::factory()->finance()->create();

        $this->actingAs($user)->get(route('items.register'))->assertForbidden();
        $this->actingAs($user)->post(route('items.store'), $this->validPayload())->assertForbidden();
    }

    public function test_admin_can_view_the_register_page(): void
    {
        $admin = User::factory()->admin()->create();
        $category = ItemCategory::factory()->create();

        $this->actingAs($admin)
            ->get(route('items.register'))
            ->assertOk()
            ->assertSee('Register Item')
            ->assertSee('Create User')
            ->assertSee($category->name);
    }

    public function test_admin_can_register_an_item(): void
    {
        $admin = User::factory()->admin()->create();
        $category = ItemCategory::factory()->create();

        $response = $this->actingAs($admin)->post(route('items.store'), $this->validPayload([
            'category_id' => $category->id,
            'name' => 'Cotton Fabric',
        ]));

        $response->assertSessionHas('toast');
        $this->assertDatabaseHas('items', [
            'name' => 'Cotton Fabric',
            'category_id' => $category->id,
            'status' => 'active',
        ]);
    }

    public function test_validation_requires_category_name_and_price(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('items.store'), [])
            ->assertSessionHasErrors(['category_id', 'name', 'unit', 'selling_price']);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'category_id' => ItemCategory::factory()->create()->id,
            'name' => 'Cotton Fabric',
            'description' => '100% cotton',
            'unit' => 'Meter',
            'selling_price' => 12.50,
            'status' => 'active',
        ], $overrides);
    }
}
