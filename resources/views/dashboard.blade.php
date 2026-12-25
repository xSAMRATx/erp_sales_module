<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Dashboard</h2></x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ([
                ['Total Revenue', \App\Support\Money::format($stats['total_revenue'])],
                ['This Month Revenue', \App\Support\Money::format($stats['month_revenue'])],
                ['Total Sales', $stats['total_sales']],
                ['Customers', $stats['customers']],
                ['Products', $stats['products']],
                ['Low Stock Products', $stats['low_stock']],
            ] as [$label, $value])
                <div class="bg-white shadow-sm rounded-lg p-6"><p class="text-sm text-gray-500">{{ $label }}</p><p class="text-2xl font-bold mt-1">{{ $value }}</p></div>
            @endforeach
        </div>
        <div class="grid lg:grid-cols-3 gap-4 mt-4">
            <div class="bg-white shadow-sm rounded-lg p-6"><h3 class="font-semibold mb-3">Recent Sales</h3>
                @forelse ($recentSales as $sale)<div class="flex justify-between border-b py-2 text-sm">
                    <a class="text-indigo-600" href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_number }}</a>
                    <span>{{ $sale->customer->name }}</span><span>{{ \App\Support\Money::format($sale->total_amount) }}</span></div>
                @empty<p class="text-sm text-gray-500">No sales yet.</p>@endforelse
            </div>
            <div class="bg-white shadow-sm rounded-lg p-6"><h3 class="font-semibold mb-3">Top Products</h3>
                @forelse ($topProducts as $product)<div class="flex justify-between border-b py-2 text-sm"><span>{{ $product->name }}</span><span>{{ $product->sold_quantity }} sold</span></div>
                @empty<p class="text-sm text-gray-500">No sales yet.</p>@endforelse
            </div>
            <div class="bg-white shadow-sm rounded-lg p-6"><h3 class="font-semibold mb-3">Low Stock</h3>
                @forelse ($lowStockProducts as $product)<div class="flex justify-between border-b py-2 text-sm">
                    <a class="text-indigo-600" href="{{ route('products.edit', $product) }}">{{ $product->name }}</a><span class="text-red-600">{{ $product->stock }} left</span></div>
                @empty<p class="text-sm text-gray-500">Stock is healthy.</p>@endforelse
            </div>
        </div>

    </div></div>
</x-app-layout>
