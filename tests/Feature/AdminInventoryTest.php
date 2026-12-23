<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_pages_require_an_admin_login(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect(route('login'));

        $user = User::create([
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'password' => 'a-secure-test-password',
            'role' => 'staff',
        ]);

        $this->actingAs($user)->get(route('admin.products.index'))->assertForbidden();
    }

    public function test_admin_can_log_in_and_load_inventory_pages(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'a-secure-test-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.categories.index'))->assertOk();
        $this->get(route('admin.categories.create'))->assertOk();
        $this->get(route('admin.products.index'))->assertOk();
        $this->get(route('admin.products.create'))->assertOk();
        $this->get(route('admin.stock-movements.index'))->assertOk();
    }

    public function test_admin_can_create_product_with_audited_opening_stock(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create(['name' => 'ភេសជ្ជៈ']);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'sku' => 'DRINK-01',
            'name' => 'ទឹកសុទ្ធ',
            'cost_price_usd' => '0.10',
            'selling_price_usd' => '0.25',
            'reorder_level' => 3,
            'initial_quantity' => 12,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('sku', 'DRINK-01')->firstOrFail();
        $this->assertSame(12, $product->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'movement_type' => 'opening',
            'quantity_delta' => 12,
            'stock_after' => 12,
            'user_id' => $admin->id,
        ]);
    }

    public function test_stock_adjustment_is_audited_and_cannot_make_quantity_negative(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create(['name' => 'អាហារ']);
        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'FOOD-01',
            'name' => 'នំប៉័ង',
            'quantity' => 4,
            'reorder_level' => 1,
        ]);

        $this->actingAs($admin)->post(route('admin.products.stock', $product), [
            'movement_type' => 'stock_out',
            'quantity' => 2,
            'reason' => 'ខូច',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertSame(2, $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'quantity_delta' => -2,
            'stock_after' => 2,
            'reason' => 'ខូច',
        ]);

        $this->post(route('admin.products.stock', $product), [
            'movement_type' => 'stock_out',
            'quantity' => 3,
            'reason' => 'លក់',
        ])->assertSessionHasErrors('quantity');

        $this->assertSame(2, $product->fresh()->quantity);
        $this->assertSame(1, StockMovement::where('product_id', $product->id)->count());
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'a-secure-test-password',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
