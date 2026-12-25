<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Products</h2></x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between mb-4"><span></span><a href="{{ route('products.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">+ New Product</a></div>
        @include('partials.search', ['placeholder' => 'Search name or SKU'])
        <div class="bg-white shadow-sm rounded-lg p-6"><div class="overflow-x-auto"><table class="min-w-full text-sm">
            <thead><tr class="text-left border-b"><th class="py-2">Name</th><th>SKU</th><th>Price</th><th>Stock</th><th class="text-right">Actions</th></tr></thead>
            <tbody>@forelse ($products as $product)<tr class="border-b">
                <td class="py-3 font-medium"><a class="text-indigo-600" href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td>
                <td>{{ $product->sku ?? '—' }}</td><td>{{ \App\Support\Money::format($product->price) }}</td>
                <td>@if ($product->is_low_stock)<span class="rounded bg-red-100 text-red-700 px-2 py-1">{{ $product->stock }} low</span>@else{{ $product->stock }}@endif</td>
                <td class="text-right whitespace-nowrap"><a class="text-indigo-600 mr-3" href="{{ route('products.edit', $product) }}">Edit</a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline" data-confirm="Delete this product?">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form></td>
            </tr>@empty<tr><td colspan="5" class="py-6 text-center text-gray-500">No products found.</td></tr>@endforelse</tbody>
        </table></div><div class="mt-4">{{ $products->links() }}</div></div>

    </div></div>
</x-app-layout>
