<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    // Workflow: guest must never see or change sales data.
    public function test_guest_cannot_access_sales(): void
    {
        $this->get('/sales')->assertRedirect('/login');
        $this->postJson('/sales', [])->assertUnauthorized();
    }

    // Workflow: create sale -> server computes total (client total ignored) -> stock decreases.
    public function test_store_computes_total_on_server_and_reduces_stock(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'stock' => 10]);

        $this->actingAs(User::factory()->create())
            ->postJson('/sales', [
                'customer_id' => $customer->id,
                'product_id' => [$product->id],
                'quantity' => [$product->id => 2],
                'discount' => [$product->id => 10],
                'total_amount' => 1,
                'sale_date' => today()->toDateString(),
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('sales', ['customer_id' => $customer->id, 'total_amount' => '180.00']);
        $this->assertSame(8, $product->fresh()->stock);
    }

    // Workflow: quantity above stock -> 422 and nothing is saved.
    public function test_store_rejects_quantity_above_stock(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'stock' => 1]);

        $this->actingAs(User::factory()->create())
            ->postJson('/sales', [
                'customer_id' => $customer->id,
                'product_id' => [$product->id],
                'quantity' => [$product->id => 5],
                'sale_date' => today()->toDateString(),
            ])
            ->assertUnprocessable();

        $this->assertDatabaseCount('sales', 0);
        $this->assertSame(1, $product->fresh()->stock);
    }

    // Workflow: update sale -> old stock restored, new lines and total saved.
    public function test_update_restores_stock_and_recalculates_total(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['price' => 50, 'stock' => 10]);

        $this->actingAs($user)->postJson('/sales', [
            'customer_id' => $customer->id,
            'product_id' => [$product->id],
            'quantity' => [$product->id => 4],
            'sale_date' => today()->toDateString(),
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->assertSame(6, $product->fresh()->stock);

        $this->actingAs($user)->putJson("/sales/{$sale->id}", [
            'customer_id' => $customer->id,
            'product_id' => [$product->id],
            'quantity' => [$product->id => 1],
            'discount' => [$product->id => 20],
            'sale_date' => today()->subDay()->toDateString(),
        ])->assertOk();

        $this->assertSame('40.00', $sale->fresh()->total_amount);
        $this->assertSame(9, $product->fresh()->stock);
    }

    // Workflow: delete sale -> stock restored and sale soft-deleted.
    public function test_destroy_restores_stock_and_soft_deletes(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['price' => 50, 'stock' => 10]);

        $this->actingAs($user)->postJson('/sales', [
            'customer_id' => $customer->id,
            'product_id' => [$product->id],
            'quantity' => [$product->id => 3],
            'sale_date' => today()->toDateString(),
        ])->assertOk();

        $sale = Sale::firstOrFail();

        $this->actingAs($user)->deleteJson("/sales/{$sale->id}")->assertOk();

        $this->assertSoftDeleted($sale);
        $this->assertSame(10, $product->fresh()->stock);
    }

    // Workflow: create/edit pages render the product line form.
    public function test_create_and_edit_pages_render(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['name' => 'Keyboard', 'price' => 120, 'stock' => 5]);

        $this->actingAs($user)->get('/sales/create')
            ->assertOk()->assertSee('Keyboard')->assertSee('Add Product');

        $this->actingAs($user)->postJson('/sales', [
            'customer_id' => $customer->id,
            'product_id' => [$product->id],
            'quantity' => [$product->id => 1],
            'sale_date' => today()->toDateString(),
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->actingAs($user)->get("/sales/{$sale->id}/edit")
            ->assertOk()->assertSee('Update Sale');
        $this->assertDatabaseHas('sale_product', [
            'sale_id' => $sale->id, 'product_id' => $product->id, 'unit_price' => '120.00',
        ]);
    }
}
