<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Product</h2></x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white shadow-sm rounded-lg p-6"><div class="flex justify-between"><h3 class="text-lg font-semibold">{{ $product->name }}</h3><a href="{{ route('products.edit', $product) }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">Edit</a></div>
        <dl class="grid sm:grid-cols-3 gap-4 mt-4 text-sm">
            <div><dt class="text-gray-500">SKU</dt><dd>{{ $product->sku ?? '—' }}</dd></div>
            <div><dt class="text-gray-500">Price</dt><dd>{{ \App\Support\Money::format($product->price) }}</dd></div>
            <div><dt class="text-gray-500">Stock</dt><dd>{{ $product->stock }}@if ($product->is_low_stock) <span class="text-red-600">(low)</span>@endif</dd></div>
        </dl></div>

    </div></div>
</x-app-layout>
