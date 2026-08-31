<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocks_unauthenticated_users_from_accessing_the_create_user_routes(): void
    {
        $this->get(route('admin.users.create'))->assertRedirect(route('login'));
        $this->post(route('admin.users.store'))->assertRedirect(route('login'));
    }

    public function test_blocks_finance_users_from_creating_users(): void
    {
        $user = User::factory()->finance()->create();

        $this->actingAs($user)
            ->get(route('admin.users.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.users.store'), $this->validPayload())
            ->assertForbidden();
    }

    public function test_allows_admin_users_to_view_the_create_user_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Create User')
            ->assertSee('Item Stock')
            ->assertSee('Log out');
    }

    public function test_allows_admin_users_to_create_users(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->validPayload());

        $response->assertSessionHas('toast');
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'role' => 'admin',
        ]);
    }

    private function validPayload(): array
    {
        return [
            'first_name' => 'John',
            'middle_name' => 'M',
            'last_name' => 'Smith',
            'email' => 'john@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
        ];
    }
}
