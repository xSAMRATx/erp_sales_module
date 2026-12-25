<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(): View
    {
        $sales = Sale::with('customer', 'products')->latest()->paginate();

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $customers = Customer::all();
        $products = Product::all();

        return view('sales.create', compact('customers', 'products'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request, afterOrEqualToday: true);

        DB::transaction(fn () => $this->saveSale(new Sale, $data));

        return response()->json([
            'success' => true,
            'message' => 'Sale has been created successfully!',
            'redirect' => route('sales.index'),
        ]);
    }

    public function show(Sale $sale): RedirectResponse
    {
        return redirect()->route('sales.edit', $sale);
    }

    public function edit(Sale $sale): View
    {
        $sale->load('customer', 'products');
        $customers = Customer::pluck('name', 'id')->toArray();
        $products = Product::pluck('name', 'id')->toArray();

        return view('sales.edit', compact('customers', 'products', 'sale'));
    }

    public function update(Request $request, Sale $sale): JsonResponse
    {
        $data = $this->validated($request, afterOrEqualToday: false);

        DB::transaction(fn () => $this->saveSale($sale, $data));

        return response()->json([
            'success' => true,
            'message' => 'Sale has been updated successfully!',
            'redirect' => route('sales.index'),
        ]);
    }

    public function destroy(Sale $sale): JsonResponse
    {
        DB::transaction(function () use ($sale) {
            $this->restoreStock($sale);
            $sale->products()->detach();
            $sale->delete();
        });

        return response()->json(['success' => true, 'message' => 'Sale has been deleted successfully!']);
    }

    public function fetchSolutions(Request $request): JsonResponse
    {
        $request->validate(['solution_ids' => ['required', 'array'], 'solution_ids.*' => ['integer']]);

        return response()->json(
            Product::whereIn('id', $request->input('solution_ids'))->get(['id', 'name', 'price'])
        );
    }

    public function fetchSaleProducts(Request $request, Sale $sale): JsonResponse
    {
        $request->validate(['productIds' => ['required', 'array'], 'productIds.*' => ['integer']]);

        $products = DB::table('products')
            ->leftJoin('sale_product', function ($join) use ($sale) {
                $join->on('products.id', '=', 'sale_product.product_id')
                    ->where('sale_product.sale_id', '=', $sale->id);
            })
            ->whereIn('products.id', $request->input('productIds'))
            ->select('products.id', 'products.name', 'products.price', 'sale_product.quantity', 'sale_product.discount_percentage')
            ->get();

        return response()->json($products);
    }

    private function validated(Request $request, bool $afterOrEqualToday): array
    {
        $saleDate = ['required', 'date'];

        if ($afterOrEqualToday) {
            $saleDate[] = 'after_or_equal:today';
        }

        return $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'distinct', 'exists:products,id'],
            'quantity' => ['required', 'array'],
            'quantity.*' => ['required', 'integer', 'min:1'],
            'discount' => ['nullable', 'array'],
            'discount.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sale_date' => $saleDate,
        ], [], ['customer_id' => 'customer', 'product_id' => 'product']);
    }

    private function saveSale(Sale $sale, array $data): void
    {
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
            $lines[$productId] = ['quantity' => $quantity, 'discount_percentage' => $discount];
        }

        $sale->fill([
            'customer_id' => $data['customer_id'],
            'sale_date' => $data['sale_date'],
            'total_amount' => round($total, 2),
        ])->save();

        $sale->products()->sync($lines);
    }

    private function restoreStock(Sale $sale): void
    {
        foreach ($sale->products()->lockForUpdate()->get() as $product) {
            $product->increment('stock', $product->pivot->quantity);
        }
    }
}
