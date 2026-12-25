<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Sale Details</h2></x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex flex-wrap justify-between gap-3">
                <div><h3 class="text-lg font-semibold">{{ $sale->invoice_number }}</h3>
                <p class="text-sm text-gray-500">{{ $sale->customer->name }} · {{ $sale->sale_date->format('d M Y') }}</p></div>
                <div class="flex gap-3"><a href="{{ route('sales.invoice', $sale) }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Invoice</a><a href="{{ route('sales.edit', $sale) }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">Edit</a></div>
            </div>
            <div class="mt-6">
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
        </div>

    </div></div>
</x-app-layout>
