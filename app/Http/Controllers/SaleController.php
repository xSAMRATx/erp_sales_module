<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(private SaleService $sales) {}

    public function index(Request $request): View
    {
        $sales = Sale::with('customer', 'products')
            ->search($request->string('search')->trim()->value() ?: null)
            ->when($request->filled('from'), fn ($q) => $q->whereDate('sale_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('sale_date', '<=', $request->date('to')))
            ->latest('sale_date')->latest('id')
            ->paginate(config('erp.per_page'))->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        return view('sales.create', $this->formData(new Sale));
    }

    public function store(SaleRequest $request): JsonResponse|RedirectResponse
    {
        $sale = $this->sales->save(new Sale, $request->validated());

        return $this->saved($request, $sale, 'Sale created successfully.');
    }

    public function show(Sale $sale): View
    {
        $sale->load('customer', 'saleProducts.product');

        return view('sales.show', compact('sale'));
    }

    public function invoice(Sale $sale): View
    {
        $sale->load('customer', 'saleProducts.product');

        return view('sales.invoice', compact('sale'));
    }

    public function edit(Sale $sale): View
    {
        return view('sales.edit', $this->formData($sale->load('saleProducts')));
    }

    public function update(SaleRequest $request, Sale $sale): JsonResponse|RedirectResponse
    {
        $this->sales->save($sale, $request->validated());

        return $this->saved($request, $sale, 'Sale updated successfully.');
    }

    public function destroy(Request $request, Sale $sale): JsonResponse|RedirectResponse
    {
        $this->sales->delete($sale);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Sale deleted successfully.']);
        }

        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully.');
    }

    private function formData(Sale $sale): array
    {
        return [
            'sale' => $sale,
            'customers' => Customer::orderBy('name')->get(['id', 'name']),
            'products' => Product::orderBy('name')->get(['id', 'name', 'sku', 'price', 'stock']),
        ];
    }

    private function saved(Request $request, Sale $sale, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => route('sales.show', $sale),
            ]);
        }

        return redirect()->route('sales.show', $sale)->with('success', $message);
    }
}
