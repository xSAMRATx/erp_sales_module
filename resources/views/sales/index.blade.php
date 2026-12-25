<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Sales</h2></x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between mb-4"><span></span><a href="{{ route('sales.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">+ New Sale</a></div>
        <form method="GET" class="flex flex-wrap gap-3 mb-4">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search invoice, customer or product" class="w-72 rounded-md border-gray-300 shadow-sm">
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-md border-gray-300 shadow-sm">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-md border-gray-300 shadow-sm">
            <button class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Filter</button>
            @if (request()->hasAny(['search','from','to']))<a href="{{ route('sales.index') }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">Clear</a>@endif
        </form>
        <div class="bg-white shadow-sm rounded-lg p-6"><div class="overflow-x-auto"><table class="min-w-full text-sm">
            <thead><tr class="text-left border-b"><th class="py-2">Invoice</th><th>Customer</th><th>Products</th><th>Date</th><th>Total</th><th class="text-right">Actions</th></tr></thead>
            <tbody>@forelse ($sales as $sale)<tr class="border-b">
                <td class="py-3 font-medium"><a class="text-indigo-600" href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_number }}</a></td>
                <td>{{ $sale->customer->name }}</td>
                <td>{{ $sale->products->pluck('name')->join(', ') }}</td>
                <td>{{ $sale->sale_date->format('d M Y') }}</td>
                <td>{{ \App\Support\Money::format($sale->total_amount) }}</td>
                <td class="text-right whitespace-nowrap">
                    <a class="text-indigo-600 mr-3" href="{{ route('sales.invoice', $sale) }}">Invoice</a>
                    <a class="text-indigo-600 mr-3" href="{{ route('sales.edit', $sale) }}">Edit</a>
                    <form method="POST" action="{{ route('sales.destroy', $sale) }}" class="inline" data-confirm="Delete this sale? Stock will be restored.">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                </td></tr>@empty<tr><td colspan="6" class="py-6 text-center text-gray-500">No sales found.</td></tr>@endforelse</tbody>
        </table></div><div class="mt-4">{{ $sales->links() }}</div></div>

    </div></div>
</x-app-layout>
