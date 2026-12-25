<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerProductTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    // Workflow: guest cannot reach customer/product screens.
    public function test_guest_cannot_access_customers_or_products(): void
    {
        $this->get('/customers')->assertRedirect('/login');
        $this->get('/products')->assertRedirect('/login');
    }

    // Workflow: create -> search -> edit -> delete a customer.
    public function test_customer_crud_and_search(): void
    {
        $this->actingAs($this->user)->post('/customers', [
            'name' => 'Rahim Traders', 'email' => 'rahim@example.com',
            'phone' => '01710000001', 'address' => 'Dhaka',
        ])->assertRedirect(route('customers.index'));

        $customer = Customer::firstOrFail();
        $this->actingAs($this->user)->get('/customers?search=Rahim')
            ->assertOk()->assertSee('Rahim Traders');
        $this->actingAs($this->user)->get('/customers?search=missing')
            ->assertOk()->assertDontSee('Rahim Traders');

        $this->actingAs($this->user)->put("/customers/{$customer->id}", [
            'name' => 'Rahim Enterprise', 'email' => 'rahim@example.com',
        ])->assertRedirect(route('customers.index'));
        $this->assertSame('Rahim Enterprise', $customer->fresh()->name);

        $this->actingAs($this->user)->delete("/customers/{$customer->id}")
            ->assertRedirect(route('customers.index'));
        $this->assertDatabaseCount('customers', 0);
    }

    // Workflow: duplicate customer email is rejected.
    public function test_customer_email_must_be_unique(): void
    {
        Customer::factory()->create(['email' => 'same@example.com']);

        $this->actingAs($this->user)->post('/customers', [
            'name' => 'Other', 'email' => 'same@example.com',
        ])->assertSessionHasErrors('email');
    }

    // Workflow: customer with sales cannot be deleted, history stays safe.
    public function test_customer_with_sales_cannot_be_deleted(): void
    {
        $customer = Customer::factory()->create();
        Sale::factory()->create(['customer_id' => $customer->id]);

        $this->actingAs($this->user)->delete("/customers/{$customer->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
    }

    // Workflow: create -> search by SKU -> low-stock flag -> edit -> delete a product.
    public function test_product_crud_search_and_low_stock(): void
    {
        $this->actingAs($this->user)->post('/products', [
            'name' => 'Wireless Mouse', 'sku' => 'MOUSE-001', 'price' => 850, 'stock' => 3,
        ])->assertRedirect(route('products.index'));

        $product = Product::firstOrFail();
        $this->assertTrue($product->is_low_stock);
        $this->actingAs($this->user)->get('/products?search=MOUSE')
            ->assertOk()->assertSee('Wireless Mouse')->assertSee('low');

        $this->actingAs($this->user)->put("/products/{$product->id}", [
            'name' => 'Wireless Mouse Pro', 'sku' => 'MOUSE-001', 'price' => 950, 'stock' => 20,
        ])->assertRedirect(route('products.index'));
        $this->assertFalse($product->fresh()->is_low_stock);

        $this->actingAs($this->user)->delete("/products/{$product->id}")
            ->assertRedirect(route('products.index'));
        $this->assertDatabaseCount('products', 0);
    }

    // Workflow: invalid product data and duplicate SKU are rejected.
    public function test_product_validation(): void
    {
        Product::factory()->create(['sku' => 'SKU-1']);

        $this->actingAs($this->user)->post('/products', [
            'name' => 'Copy', 'sku' => 'SKU-1', 'price' => -1, 'stock' => -5,
        ])->assertSessionHasErrors(['sku', 'price', 'stock']);
    }

    // Workflow: product used in a sale cannot be deleted.
    public function test_product_used_in_sale_cannot_be_deleted(): void
    {
        $product = Product::factory()->create();
        $sale = Sale::factory()->create();
        $sale->products()->attach($product->id, [
            'quantity' => 1, 'discount_percentage' => 0, 'unit_price' => $product->price,
        ]);

        $this->actingAs($this->user)->delete("/products/{$product->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    // Workflow: pagination follows the ERP config center of truth.
    public function test_pagination_uses_config_per_page(): void
    {
        config(['erp.per_page' => 2]);
        Customer::factory(3)->create();

        $this->actingAs($this->user)->get('/customers')
            ->assertOk()->assertViewHas('customers', fn ($p) => $p->perPage() === 2 && $p->total() === 3);
    }
}
