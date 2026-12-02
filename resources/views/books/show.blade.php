<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Book Details</h2></x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-lg">
                <h3 class="text-3xl font-bold mb-2">{{ $book->title }}</h3>
                <p class="text-lg text-gray-600 mb-6">by {{ $book->author }}</p>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 p-4 rounded border">
                        <span class="block text-sm font-bold text-gray-500">Category</span>
                        <span class="text-lg">{{ $book->category }}</span>
                    </div>
                    <div class="bg-gray-50 p-4 rounded border">
                        <span class="block text-sm font-bold text-gray-500">Price</span>
                        <span class="text-lg">₱{{ number_format($book->unit_price, 2) }}</span>
                    </div>
                    <div class="bg-gray-50 p-4 rounded border col-span-2">
                        <span class="block text-sm font-bold text-gray-500">Status</span>
                        <span class="text-lg {{ $book->availability_status == 'Available' ? 'text-green-600' : 'text-red-600' }}">{{ $book->availability_status }}</span>
                    </div>
                </div>
                <div class="mb-8">
                    <span class="block text-sm font-bold text-gray-500 mb-1">Description</span>
                    <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                </div>
                <a href="{{ route('books.index') }}" class="bg-gray-800 text-white px-6 py-2 rounded shadow transition hover:bg-gray-900">Back to Inventory</a>
            </div>
        </div>
    </div>
</x-app-layout>
