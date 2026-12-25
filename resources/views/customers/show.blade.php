<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Customer</h2></x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex justify-between"><h3 class="text-lg font-semibold">{{ $customer->name }}</h3><a href="{{ route('customers.edit', $customer) }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">Edit</a></div>
            <dl class="grid sm:grid-cols-3 gap-4 mt-4 text-sm">
                <div><dt class="text-gray-500">Email</dt><dd>{{ $customer->email ?? '—' }}</dd></div>
                <div><dt class="text-gray-500">Phone</dt><dd>{{ $customer->phone ?? '—' }}</dd></div>
                <div><dt class="text-gray-500">Address</dt><dd>{{ $customer->address ?? '—' }}</dd></div>
            </dl>
            <h4 class="font-semibold mt-8 mb-3">Recent Sales</h4>
            @forelse ($customer->sales as $sale)<div class="flex justify-between border-b py-2 text-sm">
                <a class="text-indigo-600" href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_number }}</a>
                <span>{{ $sale->sale_date->format('d M Y') }}</span><span>{{ \App\Support\Money::format($sale->total_amount) }}</span>
            </div>@empty<p class="text-gray-500 text-sm">No sales yet.</p>@endforelse
        </div>

    </div></div>
</x-app-layout>
