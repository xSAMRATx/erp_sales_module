<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Customers</h2></x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between mb-4"><span></span><a href="{{ route('customers.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">+ New Customer</a></div>
        @include('partials.search', ['placeholder' => 'Search name, email or phone'])
        <div class="bg-white shadow-sm rounded-lg p-6"><div class="overflow-x-auto"><table class="min-w-full text-sm">
            <thead><tr class="text-left border-b"><th class="py-2">Name</th><th>Email</th><th>Phone</th><th>Sales</th><th class="text-right">Actions</th></tr></thead>
            <tbody>@forelse ($customers as $customer)<tr class="border-b">
                <td class="py-3 font-medium"><a class="text-indigo-600" href="{{ route('customers.show', $customer) }}">{{ $customer->name }}</a></td>
                <td>{{ $customer->email ?? '—' }}</td><td>{{ $customer->phone ?? '—' }}</td><td>{{ $customer->sales_count }}</td>
                <td class="text-right whitespace-nowrap">
                    <a class="text-indigo-600 mr-3" href="{{ route('customers.edit', $customer) }}">Edit</a>
                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="inline" data-confirm="Delete this customer?">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                </td></tr>@empty<tr><td colspan="5" class="py-6 text-center text-gray-500">No customers found.</td></tr>@endforelse</tbody>
        </table></div><div class="mt-4">{{ $customers->links() }}</div></div>

    </div></div>
</x-app-layout>
