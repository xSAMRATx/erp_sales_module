<form id="sale-form" method="POST"
      action="{{ $sale->exists ? route('sales.update', $sale) : route('sales.store') }}"
      data-products='@json($products)'
      data-lines='@json($sale->exists ? $sale->saleProducts->map(fn ($l) => ['product_id' => $l->product_id, 'quantity' => $l->quantity, 'discount' => (float) $l->discount_percentage]) : [])'
      class="space-y-5">
    @csrf
    @if ($sale->exists) @method('PUT') @endif
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="text-sm font-medium">Customer *</label>
            <select name="customer_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Select customer</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('customer_id', $sale->customer_id) == $customer->id)>{{ $customer->name }}</option>
                @endforeach
            </select>
            @error('customer_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            @if ($customers->isEmpty())<p class="text-sm mt-1">No customers yet. <a class="text-indigo-600" href="{{ route('customers.create') }}">Create one</a>.</p>@endif
        </div>
        <div><label class="text-sm font-medium">Sale Date *</label>
            <input type="date" name="sale_date" value="{{ old('sale_date', $sale->sale_date?->toDateString() ?? today()->toDateString()) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('sale_date')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <div class="flex justify-between items-center"><h3 class="font-semibold">Products *</h3>
            <button type="button" id="add-line" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">+ Add Product</button></div>
        @error('product_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        @error('quantity')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        <div class="overflow-x-auto mt-3"><table class="min-w-full text-sm">
            <thead><tr class="text-left border-b"><th class="py-2">Product</th><th>Price</th><th>Stock</th><th>Qty</th><th>Discount %</th><th>Amount</th><th></th></tr></thead>
            <tbody id="sale-lines"></tbody>
        </table></div>
        <p class="text-right font-bold mt-4">Total: <span id="sale-total">{{ config('erp.currency') }} 0.00</span></p>
    </div>

    <div class="flex gap-3"><button class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">{{ $sale->exists ? 'Update Sale' : 'Create Sale' }}</button>
        <a href="{{ route('sales.index') }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">Cancel</a></div>
</form>
