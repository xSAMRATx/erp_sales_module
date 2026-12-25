<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function save(Sale $sale, array $data): Sale
    {
        return DB::transaction(function () use ($sale, $data) {
            if ($sale->exists) {
                $this->restoreStock($sale);
            }

            $productIds = collect($data['product_id'])->map(fn ($id) => (int) $id)->sort()->values();
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            $lines = [];
            $total = 0.0;

            foreach ($productIds as $productId) {
                $quantity = (int) ($data['quantity'][$productId] ?? 0);
                $discount = (float) ($data['discount'][$productId] ?? 0);
                $product = $products[$productId];

                if ($quantity < 1) {
                    throw ValidationException::withMessages(['quantity' => ["Quantity is required for {$product->name}."]]);
                }

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages(['quantity' => ["Only {$product->stock} unit(s) of {$product->name} in stock."]]);
                }

                $product->decrement('stock', $quantity);
                $total += $product->price * $quantity * (1 - $discount / 100);
                $lines[$productId] = [
                    'quantity' => $quantity,
                    'discount_percentage' => $discount,
                    'unit_price' => $product->price,
                ];
            }

            $sale->fill([
                'customer_id' => $data['customer_id'],
                'sale_date' => $data['sale_date'],
                'total_amount' => round($total, 2),
            ])->save();

            $sale->products()->sync($lines);

            return $sale;
        });
    }

    public function delete(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            $this->restoreStock($sale);
            $sale->products()->detach();
            $sale->delete();
        });
    }

    private function restoreStock(Sale $sale): void
    {
        $lines = $sale->saleProducts()->orderBy('product_id')->get();
        $products = Product::whereIn('id', $lines->pluck('product_id'))
            ->lockForUpdate()->get()->keyBy('id');

        foreach ($lines as $line) {
            $products[$line->product_id]?->increment('stock', $line->quantity);
        }
    }
}
