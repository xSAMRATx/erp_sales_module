<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$from, $to] = $this->range($request);
        $sales = Sale::whereDate('sale_date', '>=', $from)->whereDate('sale_date', '<=', $to);

        $summary = [
            'revenue' => (clone $sales)->sum('total_amount'),
            'orders' => (clone $sales)->count(),
            'average' => (clone $sales)->avg('total_amount') ?? 0,
        ];

        $byCustomer = (clone $sales)
            ->join('customers', 'customers.id', '=', 'sales.customer_id')
            ->groupBy('customers.id', 'customers.name')
            ->select('customers.name', DB::raw('COUNT(sales.id) as orders'), DB::raw('SUM(sales.total_amount) as revenue'))
            ->orderByDesc('revenue')->limit(10)->get();

        $byProduct = DB::table('sale_product')
            ->join('sales', 'sales.id', '=', 'sale_product.sale_id')
            ->join('products', 'products.id', '=', 'sale_product.product_id')
            ->whereNull('sales.deleted_at')
            ->whereDate('sales.sale_date', '>=', $from)->whereDate('sales.sale_date', '<=', $to)
            ->groupBy('products.id', 'products.name')
            ->select('products.name', DB::raw('SUM(sale_product.quantity) as quantity'),
                DB::raw('SUM(sale_product.unit_price * sale_product.quantity * (1 - sale_product.discount_percentage / 100)) as revenue'))
            ->orderByDesc('revenue')->limit(10)->get();

        $recent = Sale::with('customer')->whereDate('sale_date', '>=', $from)->whereDate('sale_date', '<=', $to)
            ->latest('sale_date')->paginate(config('erp.per_page'))->withQueryString();

        return view('reports.index', compact('from', 'to', 'summary', 'byCustomer', 'byProduct', 'recent'));
    }

    public function export(Request $request): StreamedResponse
    {
        [$from, $to] = $this->range($request);

        return response()->streamDownload(function () use ($from, $to) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Invoice', 'Date', 'Customer', 'Total']);

            Sale::with('customer')->whereDate('sale_date', '>=', $from)->whereDate('sale_date', '<=', $to)
                ->orderBy('sale_date')->chunk(500, function ($sales) use ($out) {
                    foreach ($sales as $sale) {
                        fputcsv($out, [$sale->invoice_number, $sale->sale_date->toDateString(), $sale->customer->name, $sale->total_amount]);
                    }
                });

            fclose($out);
        }, "sales-report-{$from}-to-{$to}.csv", ['Content-Type' => 'text/csv']);
    }

    private function range(Request $request): array
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        return [$data['from'] ?? now()->startOfMonth()->toDateString(), $data['to'] ?? now()->toDateString()];
    }
}
