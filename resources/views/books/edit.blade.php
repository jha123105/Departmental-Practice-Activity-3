<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Book</h2></x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-lg">
                @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul></div> @endif
                <form action="{{ route('books.update', $book) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4"><label class="block font-bold mb-1">Title</label><input type="text" name="title" value="{{ old('title', $book->title) }}" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required></div>
                    <div class="mb-4"><label class="block font-bold mb-1">Author</label><input type="text" name="author" value="{{ old('author', $book->author) }}" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required></div>
                    <div class="mb-4"><label class="block font-bold mb-1">Category</label>
                        <select name="category" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required>
                            @foreach(['Fiction','Nonfiction','Academic',"Children's Books"] as $cat)
                                <option value="{{ $cat }}" {{ $book->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4"><label class="block font-bold mb-1">Unit Price (₱)</label><input type="number" step="0.01" name="unit_price" value="{{ old('unit_price', $book->unit_price) }}" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required></div>
                    <div class="mb-4"><label class="block font-bold mb-1">Availability Status</label>
                        <select name="availability_status" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required>
                            <option value="Available" {{ $book->availability_status == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Unavailable" {{ $book->availability_status == 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                    <div class="mb-6"><label class="block font-bold mb-1">Description</label><textarea name="description" rows="4" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required>{{ old('description', $book->description) }}</textarea></div>
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded shadow transition">Update Book</button>
                    <a href="{{ route('books.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
