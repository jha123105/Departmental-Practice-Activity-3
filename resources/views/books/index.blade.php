<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Book Inventory</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                @if(session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif
                <div class="flex justify-between mb-4">
                    <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow">Add Book</a>
                    <a href="{{ route('reports.index') }}" class="bg-purple-600 text-white px-4 py-2 rounded shadow">View Reports</a>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 border-b"><tr><th class="p-3">Title</th><th class="p-3">Author</th><th class="p-3">Category</th><th class="p-3">Price</th><th class="p-3">Status</th><th class="p-3">Actions</th></tr></thead>
                    <tbody>
                        @forelse($books as $book)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-semibold">{{ $book->title }}</td>
                                <td class="p-3">{{ $book->author }}</td>
                                <td class="p-3">{{ $book->category }}</td>
                                <td class="p-3">₱{{ number_format($book->unit_price, 2) }}</td>
                                <td class="p-3"><span class="px-2 py-1 text-xs rounded {{ $book->availability_status == 'Available' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">{{ $book->availability_status }}</span></td>
                                <td class="p-3 space-x-2">
                                    <a href="{{ route('books.show', $book) }}" class="text-blue-500 hover:underline">View</a>
                                    <a href="{{ route('books.edit', $book) }}" class="text-yellow-500 hover:underline">Edit</a>
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this book?')">
                                        @csrf @method('DELETE') <button class="text-red-500 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-3 text-center text-gray-500">No books found in inventory.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
