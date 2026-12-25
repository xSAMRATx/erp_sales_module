<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Sales Report</h2></x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <form method="GET" class="flex flex-wrap gap-3 mb-4">
            <input type="date" name="from" value="{{ $from }}" class="rounded-md border-gray-300 shadow-sm">
            <input type="date" name="to" value="{{ $to }}" class="rounded-md border-gray-300 shadow-sm">
            <button class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Filter</button>
            <a href="{{ route('reports.export', ['from' => $from, 'to' => $to]) }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">Export CSV</a>
        </form>
        @error('to')<p class="text-red-600 text-sm mb-3">{{ $message }}</p>@enderror
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="bg-white shadow-sm rounded-lg p-6"><p class="text-sm text-gray-500">Revenue</p><p class="text-2xl font-bold">{{ \App\Support\Money::format($summary['revenue']) }}</p></div>
            <div class="bg-white shadow-sm rounded-lg p-6"><p class="text-sm text-gray-500">Orders</p><p class="text-2xl font-bold">{{ $summary['orders'] }}</p></div>
            <div class="bg-white shadow-sm rounded-lg p-6"><p class="text-sm text-gray-500">Average Order</p><p class="text-2xl font-bold">{{ \App\Support\Money::format($summary['average']) }}</p></div>
        </div>
        <div class="grid lg:grid-cols-2 gap-4 mt-4">
            <div class="bg-white shadow-sm rounded-lg p-6"><h3 class="font-semibold mb-3">Top Customers</h3>
                @forelse ($byCustomer as $row)<div class="flex justify-between border-b py-2 text-sm"><span>{{ $row->name }} ({{ $row->orders }})</span><span>{{ \App\Support\Money::format($row->revenue) }}</span></div>
                @empty<p class="text-sm text-gray-500">No sales in this range.</p>@endforelse</div>
            <div class="bg-white shadow-sm rounded-lg p-6"><h3 class="font-semibold mb-3">Top Products</h3>
                @forelse ($byProduct as $row)<div class="flex justify-between border-b py-2 text-sm"><span>{{ $row->name }} ({{ $row->quantity }})</span><span>{{ \App\Support\Money::format($row->revenue) }}</span></div>
                @empty<p class="text-sm text-gray-500">No sales in this range.</p>@endforelse</div>
        </div>
        <div class="bg-white shadow-sm rounded-lg p-6 mt-4"><h3 class="font-semibold mb-3">Sales in Range</h3>
            @forelse ($recent as $sale)<div class="flex justify-between border-b py-2 text-sm">
                <a class="text-indigo-600" href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_number }}</a>
                <span>{{ $sale->customer->name }}</span><span>{{ $sale->sale_date->format('d M Y') }}</span><span>{{ \App\Support\Money::format($sale->total_amount) }}</span></div>
            @empty<p class="text-sm text-gray-500">No sales in this range.</p>@endforelse
            <div class="mt-4">{{ $recent->links() }}</div>
        </div>

    </div></div>
</x-app-layout>
