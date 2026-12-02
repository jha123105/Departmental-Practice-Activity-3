<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Book Inventory Reports') }}</h2>
            <a href="{{ route('books.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition shadow">&larr; Return to Inventory</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                
                <form action="{{ route('reports.index') }}" method="GET" class="flex gap-4 items-end mb-6 bg-gray-50 p-4 rounded border border-gray-200">
                    <div>
                        <label class="block text-sm font-bold mb-1 text-gray-700">Category</label>
                        <select name="category" class="border p-2 rounded w-48 focus:ring focus:ring-blue-200">
                            <option value="">All Categories</option>
                            @foreach(['Fiction','Nonfiction','Academic',"Children's Books"] as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1 text-gray-700">Availability</label>
                        <select name="status" class="border p-2 rounded w-48 focus:ring focus:ring-blue-200">
                            <option value="">All Statuses</option>
                            <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Unavailable" {{ request('status') == 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-bold transition shadow">Apply Filters</button>
                    <a href="{{ route('reports.index') }}" class="text-gray-500 hover:text-gray-800 underline pb-2 font-medium">Reset</a>
                </form>

                <div class="flex gap-3 mb-4">
                    <a href="{{ route('reports.pdf', request()->query()) }}" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded font-bold shadow transition">Export to PDF</a>
                    <a href="{{ route('reports.excel', request()->query()) }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded font-bold shadow transition">Export to Excel (CSV)</a>
                </div>

                <div class="overflow-x-auto border rounded-lg">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-100 border-b border-gray-300">
                            <tr>
                                <th class="p-4 font-bold text-gray-700">Title</th>
                                <th class="p-4 font-bold text-gray-700">Author</th>
                                <th class="p-4 font-bold text-gray-700">Category</th>
                                <th class="p-4 font-bold text-gray-700">Unit Price</th>
                                <th class="p-4 font-bold text-gray-700">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($books as $book)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-medium">{{ $book->title }}</td>
                                    <td class="p-4 text-gray-600">{{ $book->author }}</td>
                                    <td class="p-4 text-gray-600">{{ $book->category }}</td>
                                    <td class="p-4 text-gray-600">₱{{ number_format($book->unit_price, 2) }}</td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full {{ $book->availability_status == 'Available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $book->availability_status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-8 text-center text-gray-500 font-medium">No books found matching your selected filters.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
