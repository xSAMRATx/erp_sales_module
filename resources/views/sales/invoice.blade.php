<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $sale->invoice_number }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 print:bg-white">
    <div class="max-w-3xl mx-auto my-8 bg-white shadow print:shadow-none p-8">
        <div class="flex justify-between">
            <div><h1 class="text-2xl font-bold">{{ config('app.name') }}</h1><p class="text-gray-500">Invoice</p></div>
            <div class="text-right"><p class="font-semibold">{{ $sale->invoice_number }}</p><p class="text-gray-500">{{ $sale->sale_date->format('d M Y') }}</p></div>
        </div>
        <div class="mt-8 text-sm"><p class="text-gray-500">Billed to</p>
            <p class="font-semibold">{{ $sale->customer->name }}</p>
            @if ($sale->customer->email)<p>{{ $sale->customer->email }}</p>@endif
            @if ($sale->customer->phone)<p>{{ $sale->customer->phone }}</p>@endif
            @if ($sale->customer->address)<p>{{ $sale->customer->address }}</p>@endif
        </div>
        <div class="mt-8">
            <div class="overflow-x-auto"><table class="min-w-full text-sm">
                <thead><tr class="text-left border-b"><th class="py-2">Product</th><th>Unit Price</th><th>Qty</th><th>Discount</th><th class="text-right">Line Total</th></tr></thead>
                <tbody>@foreach ($sale->saleProducts as $line)<tr class="border-b">
                    <td class="py-3">{{ $line->product->name }}</td>
                    <td>{{ \App\Support\Money::format($line->unit_price) }}</td><td>{{ $line->quantity }}</td>
                    <td>{{ rtrim(rtrim($line->discount_percentage, '0'), '.') }}%</td>
                    <td class="text-right">{{ \App\Support\Money::format($line->line_total) }}</td>
                </tr>@endforeach</tbody>
            </table></div>
            <p class="text-right font-bold mt-4">Total: {{ \App\Support\Money::format($sale->total_amount) }}</p>
</div>
        <div class="mt-8 flex gap-3 print:hidden">
            <button onclick="window.print()" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Print / Save PDF</button>
            <a href="{{ route('sales.show', $sale) }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">Back</a>
        </div>
    </div>
</body></html>
