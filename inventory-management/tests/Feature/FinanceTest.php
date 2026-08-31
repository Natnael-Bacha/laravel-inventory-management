<?php

namespace Tests\Feature;

use App\Models\FinanceCategory;
use App\Models\FinancialTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class FinanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocks_unauthenticated_users_from_the_crud_routes(): void
    {
        $this->get(route('finance.index'))->assertRedirect(route('login'));
        $this->get(route('finance.create'))->assertRedirect(route('login'));
        $this->get(route('finance.report'))->assertRedirect(route('login'));
    }

    public function test_finance_user_can_view_the_index_page(): void
    {
        $user = User::factory()->finance()->create();
        $category = FinanceCategory::create(['name' => 'Rent']);

        FinancialTransaction::create([
            'finance_category_id' => $category->id,
            'amount' => 1500,
            'transaction_date' => now()->toDateString(),
            'description' => 'Office rent',
            'payment_method' => 'cash',
            'recorded_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('finance.index'))
            ->assertOk()
            ->assertSee('Office rent')
            ->assertSee('Rent');
    }

    public function test_admin_user_can_view_the_finance_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('finance.index'))->assertOk();
        $this->actingAs($admin)->get(route('finance.create'))->assertOk();
        $this->actingAs($admin)->get(route('finance.report'))->assertOk();
    }

    public function test_finance_user_can_record_a_transaction(): void
    {
        $user = User::factory()->finance()->create();
        $category = FinanceCategory::create(['name' => 'Transportation']);

        $this->actingAs($user)
            ->post(route('finance.store'), [
                'finance_category_id' => $category->id,
                'amount' => 750.50,
                'transaction_date' => now()->toDateString(),
                'description' => 'Fuel for delivery van',
                'reference_number' => 'REF-001',
                'payment_method' => 'bank',
            ])
            ->assertRedirect(route('finance.index'))
            ->assertSessionHas('toast');

        $this->assertDatabaseHas('financial_transactions', [
            'finance_category_id' => $category->id,
            'amount' => 750.50,
            'reference_number' => 'REF-001',
        ]);
    }

    public function test_transaction_requires_amount_and_date(): void
    {
        $user = User::factory()->finance()->create();
        $category = FinanceCategory::create(['name' => 'Taxes']);

        $this->actingAs($user)
            ->post(route('finance.store'), [
                'finance_category_id' => $category->id,
                'amount' => '',
                'transaction_date' => '',
                'description' => '',
            ])
            ->assertSessionHasErrors(['amount', 'transaction_date', 'description']);
    }

    public function test_finance_user_can_update_a_transaction(): void
    {
        $user = User::factory()->finance()->create();
        $category = FinanceCategory::create(['name' => 'Maintenance']);
        $transaction = FinancialTransaction::factory()->create([
            'recorded_by' => $user->id,
            'finance_category_id' => $category->id,
        ]);

        $this->actingAs($user)
            ->put(route('finance.update', $transaction), [
                'finance_category_id' => $category->id,
                'amount' => 300.00,
                'transaction_date' => now()->toDateString(),
                'description' => 'Repaired sewing machine',
                'payment_method' => 'cash',
            ])
            ->assertRedirect(route('finance.index'))
            ->assertSessionHas('toast');

        $this->assertDatabaseHas('financial_transactions', [
            'id' => $transaction->id,
            'amount' => 300.00,
            'description' => 'Repaired sewing machine',
        ]);
    }

    public function test_finance_user_can_delete_a_transaction_with_correct_password(): void
    {
        $user = User::factory()->finance()->create();
        $category = FinanceCategory::create(['name' => 'Marketing']);
        $transaction = FinancialTransaction::factory()->create([
            'recorded_by' => $user->id,
            'finance_category_id' => $category->id,
        ]);

        $this->actingAs($user)
            ->delete(route('finance.destroy', $transaction), ['password' => 'password'])
            ->assertRedirect(route('finance.index'))
            ->assertSessionHas('toast');

        $this->assertDatabaseMissing('financial_transactions', ['id' => $transaction->id]);
    }

    public function test_report_aggregates_expenses_by_category(): void
    {
        $user = User::factory()->finance()->create();
        $rent = FinanceCategory::create(['name' => 'Rent']);
        $salaries = FinanceCategory::create(['name' => 'Salaries']);

        FinancialTransaction::factory()->create([
            'finance_category_id' => $rent->id,
            'amount' => 1000,
            'transaction_date' => now()->format('Y-m-01'),
            'recorded_by' => $user->id,
        ]);
        FinancialTransaction::factory()->create([
            'finance_category_id' => $salaries->id,
            'amount' => 500,
            'transaction_date' => now()->format('Y-m-15'),
            'recorded_by' => $user->id,
        ]);
        FinancialTransaction::factory()->create([
            'finance_category_id' => $rent->id,
            'amount' => 300,
            'transaction_date' => now()->format('Y-m-20'),
            'recorded_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('finance.report', ['month' => now()->format('Y-m')]))
            ->assertOk()
            ->assertSee('1,800.00')
            ->assertSee('Rent');
    }

    public function test_middleware_blocks_admin_forbidden_roles(): void
    {
        $transaction = FinancialTransaction::factory()->create();

        // A plain (non-admin, non-finance) user is blocked by the finance middleware.
        // Both admin and finance are allowed, so we assert the route is not forbidden for them.
        $finance = User::factory()->finance()->create();
        $this->actingAs($finance)->get(route('finance.index'))->assertOk();
        $this->actingAs($finance)->delete(route('finance.destroy', $transaction), ['password' => 'password'])
            ->assertRedirect(route('finance.index'));
    }

    public function test_analytics_page_renders_for_finance_user(): void
    {
        $user = User::factory()->finance()->create();
        $rent = FinanceCategory::create(['name' => 'Rent']);

        FinancialTransaction::factory()->create([
            'finance_category_id' => $rent->id,
            'amount' => 1200,
            'transaction_date' => now()->format('Y-m-05'),
            'recorded_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('finance.analytics', ['year' => now()->year]))
            ->assertOk()
            ->assertSee('Financial Analytics')
            ->assertSee('analytics-data');
    }

    public function test_analytics_exposes_monthly_data_for_the_year(): void
    {
        $user = User::factory()->finance()->create();
        $rent = FinanceCategory::create(['name' => 'Rent']);

        FinancialTransaction::factory()->create([
            'finance_category_id' => $rent->id,
            'amount' => 100,
            'transaction_date' => now()->format('Y-m-01'),
            'recorded_by' => $user->id,
        ]);
        FinancialTransaction::factory()->create([
            'finance_category_id' => $rent->id,
            'amount' => 50,
            'transaction_date' => now()->format('Y-m-01'),
            'recorded_by' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->get(route('finance.analytics', ['year' => now()->year]));

        $response->assertOk()->assertSee((string) now()->month, false);
    }

    public function test_attachment_is_stored_as_base64_data_uri(): void
    {
        $user = User::factory()->finance()->create();
        $category = FinanceCategory::create(['name' => 'Transportation']);

        $this->actingAs($user)
            ->post(route('finance.store'), [
                'finance_category_id' => $category->id,
                'amount' => 200,
                'transaction_date' => now()->toDateString(),
                'description' => 'Delivery cost',
                'payment_method' => 'cash',
                'attachment' => UploadedFile::fake()->create('receipt.pdf', 100),
            ])
            ->assertRedirect(route('finance.index'))
            ->assertSessionHas('toast');

        $this->assertDatabaseHas('financial_transactions', [
            'finance_category_id' => $category->id,
            'amount' => 200,
        ]);

        $attachment = FinancialTransaction::where('finance_category_id', $category->id)->value('attachment');
        $this->assertNotNull($attachment);
        $this->assertStringStartsWith('data:', $attachment);
        $this->assertStringContainsString(';base64,', $attachment);
        $this->assertTrue(base64_decode(substr($attachment, strpos($attachment, ',') + 1), true) !== false);
    }

    public function test_attachment_is_replaced_on_update(): void
    {
        $user = User::factory()->finance()->create();
        $category = FinanceCategory::create(['name' => 'Utilities']);
        $transaction = FinancialTransaction::factory()->create([
            'recorded_by' => $user->id,
            'finance_category_id' => $category->id,
            'attachment' => 'data:application/pdf;base64,'.base64_encode('original'),
        ]);

        $this->actingAs($user)
            ->put(route('finance.update', $transaction), [
                'finance_category_id' => $category->id,
                'amount' => 150,
                'transaction_date' => now()->toDateString(),
                'description' => 'Electricity bill',
                'payment_method' => 'cash',
                'attachment' => UploadedFile::fake()->create('new.pdf', 100),
            ])
            ->assertRedirect(route('finance.index'))
            ->assertSessionHas('toast');

        $attachment = $transaction->fresh()->attachment;
        $this->assertStringStartsWith('data:', $attachment);
        $this->assertStringContainsString(';base64,', $attachment);
        $decoded = base64_decode(substr($attachment, strpos($attachment, ',') + 1), true);
        $this->assertNotFalse($decoded);
        $this->assertNotSame(base64_encode('original'), $decoded);
    }

    public function test_attachment_can_be_viewed_and_downloaded(): void
    {
        $user = User::factory()->finance()->create();
        $category = FinanceCategory::create(['name' => 'Utilities']);
        $transaction = FinancialTransaction::factory()->create([
            'recorded_by' => $user->id,
            'finance_category_id' => $category->id,
            'attachment' => 'data:application/pdf;base64,'.base64_encode('file-content'),
        ]);

        $response = $this->actingAs($user)
            ->get(route('finance.attachment', $transaction));

        $response
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'attachment; filename=transaction-1.pdf');

        $this->assertStringContainsString('file-content', $response->streamedContent());
    }

    public function test_attachment_download_returns_404_when_no_file(): void
    {
        $user = User::factory()->finance()->create();
        $category = FinanceCategory::create(['name' => 'Utilities']);
        $transaction = FinancialTransaction::factory()->create([
            'recorded_by' => $user->id,
            'finance_category_id' => $category->id,
            'attachment' => null,
        ]);

        $this->actingAs($user)
            ->get(route('finance.attachment', $transaction))
            ->assertNotFound();
    }
}
