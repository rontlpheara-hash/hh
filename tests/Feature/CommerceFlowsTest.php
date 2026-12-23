<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\StoreSetting;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CommerceFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_render_the_new_management_pages(): void
    {
        $admin = $this->createUser('admin', 'admin@example.com');

        $this->actingAs($admin);
        $this->get(route('admin.customers.index'))->assertOk()->assertSee('អតិថិជន');
        $this->get(route('admin.customers.create'))->assertOk()->assertSee('ឈ្មោះ');
        $this->get(route('admin.suppliers.index'))->assertOk()->assertSee('អ្នកផ្គត់ផ្គង់');
        $this->get(route('admin.suppliers.create'))->assertOk()->assertSee('អ្នកទំនាក់ទំនង');
        $this->get(route('admin.purchases.index'))->assertOk()->assertSee('ការទិញចូល');
        $this->get(route('admin.purchases.create'))->assertOk()->assertSee('កត់ត្រាការទិញចូល');
        $this->get(route('admin.reports.index'))->assertOk()->assertSee('របាយការណ៍ហាង');
        $this->get(route('admin.settings.edit'))->assertOk()->assertSee('អត្រាប្តូរប្រាក់');
        $this->get(route('admin.staff.index'))->assertOk()->assertSee('គ្រប់គ្រងបុគ្គលិក');
        $this->get(route('admin.sales.index'))->assertOk()->assertSee('ប្រវត្តិលក់');
        $this->get(route('pos.create'))->assertOk()->assertSee('លក់ទំនិញ');
    }

    public function test_purchase_receipt_adds_stock_and_records_audit(): void
    {
        $admin = $this->createUser('admin', 'admin@example.com');
        $product = $this->createProduct(2);
        $supplier = Supplier::create(['name' => 'អ្នកផ្គត់ផ្គង់ A']);

        $this->actingAs($admin)->post(route('admin.purchases.store'), [
            'supplier_id' => $supplier->id,
            'purchased_at' => '2026-12-18',
            'items' => [[
                'product_id' => $product->id,
                'quantity' => 5,
                'unit_cost_usd' => '1.25',
            ]],
        ])->assertSessionHasNoErrors();

        $purchase = Purchase::with('items')->firstOrFail();
        $this->assertSame(7, $product->fresh()->quantity);
        $this->assertSame('6.25', $purchase->total_usd);
        $this->assertSame('1.25', $product->fresh()->cost_price_usd);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'purchase_id' => $purchase->id,
            'movement_type' => 'purchase',
            'quantity_delta' => 5,
            'stock_after' => 7,
        ]);
        $this->get(route('admin.purchases.show', $purchase))->assertOk()->assertSee($purchase->invoice_number);
    }

    public function test_pos_accepts_mixed_currency_payment_and_updates_stock_atomically(): void
    {
        $admin = $this->createUser('admin', 'admin@example.com');
        $product = $this->createProduct(3, '12.50');
        $customer = Customer::create(['name' => 'អតិថិជន A']);
        StoreSetting::create(['key' => 'usd_khr_rate', 'value' => '4100']);

        $this->actingAs($admin)->post(route('pos.sales.store'), [
            'customer_id' => $customer->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'paid_usd' => '5.00',
            'paid_khr' => '82000',
        ])->assertSessionHasNoErrors();

        $sale = Sale::firstOrFail();
        $this->assertSame('25.00', $sale->total_usd);
        $this->assertSame(4100, $sale->exchange_rate_khr_per_usd);
        $this->assertSame(1, $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'sale_id' => $sale->id,
            'movement_type' => 'sale',
            'quantity_delta' => -2,
            'stock_after' => 1,
        ]);
        $this->get(route('pos.sales.show', $sale))->assertOk()->assertSee($sale->invoice_number);
        $this->get(route('admin.reports.index'))->assertOk()->assertSee('25.00')->assertSee($product->name);
    }

    public function test_pos_rejects_insufficient_stock_and_underpayment_without_partial_changes(): void
    {
        $admin = $this->createUser('admin', 'admin@example.com');
        $product = $this->createProduct(2, '4.00');
        StoreSetting::create(['key' => 'usd_khr_rate', 'value' => '4100']);
        $this->actingAs($admin);

        $this->post(route('pos.sales.store'), [
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
            'paid_usd' => '20.00',
        ])->assertSessionHasErrors('items.0.quantity');

        $this->post(route('pos.sales.store'), [
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'paid_usd' => '7.00',
        ])->assertSessionHasErrors('paid_usd');

        $this->assertSame(2, $product->fresh()->quantity);
        $this->assertSame(0, Sale::count());
        $this->assertSame(0, StockMovement::where('movement_type', 'sale')->count());
    }

    public function test_staff_can_sign_in_to_pos_but_cannot_access_admin_inventory(): void
    {
        $staff = $this->createUser('staff', 'staff@example.com');

        $this->post(route('login.store'), [
            'email' => $staff->email,
            'password' => 'a-secure-test-password',
        ])->assertRedirect(route('pos.create'));

        $this->get(route('pos.create'))->assertOk();
        $this->get(route('admin.products.index'))->assertForbidden();
    }

    public function test_staff_management_creates_and_deactivates_pos_accounts(): void
    {
        $admin = $this->createUser('admin', 'admin@example.com');

        $this->actingAs($admin)->post(route('admin.staff.store'), [
            'name' => 'Cashier',
            'email' => 'cashier@example.com',
            'password' => 'cashier-secure-password',
            'password_confirmation' => 'cashier-secure-password',
        ])->assertRedirect(route('admin.staff.index'));

        $staff = User::where('email', 'cashier@example.com')->firstOrFail();
        $this->assertSame('staff', $staff->role);
        $this->assertTrue($staff->is_active);
        $this->assertTrue(Hash::check('cashier-secure-password', $staff->password));

        $this->post(route('admin.staff.toggle', $staff))->assertRedirect(route('admin.staff.index'));
        $this->assertFalse($staff->fresh()->is_active);
    }

    public function test_deactivated_staff_cannot_sign_in(): void
    {
        $this->createUser('staff', 'disabled@example.com')->update(['is_active' => false]);

        $this->post(route('login.store'), [
            'email' => 'disabled@example.com',
            'password' => 'a-secure-test-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_can_save_the_exchange_rate_used_by_pos(): void
    {
        $admin = $this->createUser('admin', 'admin@example.com');
        $this->createProduct(1);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'usd_khr_rate' => 4100,
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('store_settings', ['key' => 'usd_khr_rate', 'value' => '4100']);
        $this->get(route('pos.create'))->assertOk()->assertSee('1 USD = 4,100 KHR');
    }

    public function test_sales_csv_export_neutralizes_spreadsheet_formulas(): void
    {
        $admin = $this->createUser('admin', 'admin@example.com');
        $customer = Customer::create(['name' => '=2+2']);
        Sale::create([
            'invoice_number' => 'INV-TEST-1',
            'cashier_id' => $admin->id,
            'customer_id' => $customer->id,
            'sold_at' => now(),
            'total_usd' => '1.00',
            'exchange_rate_khr_per_usd' => 4100,
            'paid_usd' => '1.00',
            'paid_khr' => 0,
            'change_usd' => '0.00',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reports.export', ['type' => 'sales']));

        $response->assertOk();
        $this->assertStringContainsString("'=2+2", $response->streamedContent());
    }

    private function createUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $email,
            'password' => 'a-secure-test-password',
            'role' => $role,
            'is_active' => true,
        ]);
    }

    private function createProduct(int $quantity, string $sellingPrice = '2.50'): Product
    {
        $category = Category::create(['name' => 'ទំនិញសាកល្បង']);

        return Product::create([
            'category_id' => $category->id,
            'sku' => 'SKU-'.str_pad((string) Product::count() + 1, 3, '0', STR_PAD_LEFT),
            'name' => 'ទំនិញសាកល្បង',
            'quantity' => $quantity,
            'reorder_level' => 1,
            'cost_price_usd' => '1.00',
            'selling_price_usd' => $sellingPrice,
        ]);
    }
}
