<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardReportInvoiceTest extends TestCase
{
    use RefreshDatabase;

    // Workflow: make a sale -> dashboard, report, CSV and invoice all show the same numbers.
    public function test_dashboard_report_csv_and_invoice(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create(['name' => 'Rahim Traders']);
        $product = Product::factory()->create(['name' => 'Keyboard', 'price' => 100, 'stock' => 10]);

        $this->actingAs($user)->postJson('/sales', [
            'customer_id' => $customer->id,
            'product_id' => [$product->id],
            'quantity' => [$product->id => 2],
            'discount' => [$product->id => 10],
            'sale_date' => today()->toDateString(),
        ])->assertOk();

        $sale = $customer->sales()->firstOrFail();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()->assertSee('BDT 180.00')->assertSee('Keyboard');

        $this->actingAs($user)->get('/reports?from='.today()->toDateString().'&to='.today()->toDateString())
            ->assertOk()->assertSee('Rahim Traders')->assertSee('BDT 180.00');

        $csv = $this->actingAs($user)->get('/reports/export?from='.today()->toDateString().'&to='.today()->toDateString());
        $csv->assertOk();
        $this->assertStringContainsString($sale->invoice_number, $csv->streamedContent());
        $this->assertStringContainsString('180.00', $csv->streamedContent());

        $this->actingAs($user)->get("/sales/{$sale->id}")
            ->assertOk()->assertSee($sale->invoice_number)->assertSee('Keyboard');

        $this->actingAs($user)->get("/sales/{$sale->id}/invoice")
            ->assertOk()->assertSee('Invoice')->assertSee('Rahim Traders')->assertSee('BDT 180.00');
    }

    // Workflow: product price changes later -> old invoice keeps the sold unit price.
    public function test_invoice_keeps_unit_price_snapshot(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'stock' => 10]);

        $this->actingAs($user)->postJson('/sales', [
            'customer_id' => $customer->id,
            'product_id' => [$product->id],
            'quantity' => [$product->id => 1],
            'sale_date' => today()->toDateString(),
        ])->assertOk();

        $product->update(['price' => 999]);
        $sale = $customer->sales()->firstOrFail();

        $this->actingAs($user)->get("/sales/{$sale->id}/invoice")
            ->assertOk()->assertSee('BDT 100.00')->assertDontSee('999');
    }

    // Workflow: report range must be valid and guests are blocked.
    public function test_report_validation_and_guest_access(): void
    {
        $this->get('/reports')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->get('/reports?from=2026-12-10&to=2026-12-01')
            ->assertSessionHasErrors('to');
    }

    // Workflow: sales search finds by customer name.
    public function test_sales_search(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create(['name' => 'Unique Buyer']);
        $product = Product::factory()->create(['stock' => 5]);

        $this->actingAs($user)->postJson('/sales', [
            'customer_id' => $customer->id,
            'product_id' => [$product->id],
            'quantity' => [$product->id => 1],
            'sale_date' => today()->toDateString(),
        ])->assertOk();

        $this->actingAs($user)->get('/sales?search=Unique')
            ->assertOk()->assertSee('Unique Buyer');
        $this->actingAs($user)->get('/sales?search=missing')
            ->assertOk()->assertDontSee('Unique Buyer');
    }
}
