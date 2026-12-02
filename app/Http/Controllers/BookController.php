<?php
namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller {
    public function index() {
        $books = auth()->user()->books()->latest()->get();
        return view('books.index', compact('books'));
    }
    public function create() { return view('books.create'); }
    
    public function store(Request $request) {
        // Server-side validation
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|in:Fiction,Nonfiction,Academic,Children\'s Books',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availability_status' => 'required|in:Available,Unavailable',
        ]);
        // Assign user_id to authenticated admin
        auth()->user()->books()->create($validated);
        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }
    public function show(Book $book) { return view('books.show', compact('book')); }
    public function edit(Book $book) { return view('books.edit', compact('book')); }
    
    public function update(Request $request, Book $book) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|in:Fiction,Nonfiction,Academic,Children\'s Books',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availability_status' => 'required|in:Available,Unavailable',
        ]);
        $book->update($validated);
        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }
    public function destroy(Book $book) {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
