<form method="GET" class="flex flex-wrap gap-3 mb-4">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ $placeholder ?? 'Search…' }}" class="w-72 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    {{ $slot ?? '' }}
    <button class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Search</button>
    @if (request()->hasAny(['search','from','to','low_stock']))<a href="{{ url()->current() }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">Clear</a>@endif
</form>
