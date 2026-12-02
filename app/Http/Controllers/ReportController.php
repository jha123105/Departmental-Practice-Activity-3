<?php
namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller {
    // Shared logic to get filtered data
    private function getFilteredData(Request $request) {
        $query = Book::query();
        
        // Apply Category Filter
        if ($request->filled('category')) { 
            $query->where('category', $request->category); 
        }
        
        // Apply Availability Filter
        if ($request->filled('status')) { 
            $query->where('availability_status', $request->status); 
        }
        
        return $query->latest()->get();
    }

    public function index(Request $request) {
        $books = $this->getFilteredData($request);
        return view('reports.index', compact('books'));
    }

    public function exportPdf(Request $request) {
        $books = $this->getFilteredData($request);
        $pdf = Pdf::loadView('reports.pdf', compact('books'));
        return $pdf->download('book_inventory_report.pdf');
    }

    public function exportExcel(Request $request) {
        $books = $this->getFilteredData($request);
        return response()->streamDownload(function () use ($books) {
            $file = fopen('php://output', 'w');
            // CSV Headers
            fputcsv($file, ['Book Title', 'Author', 'Category', 'Unit Price', 'Status']);
            // Data Rows
            foreach ($books as $book) {
                fputcsv($file, [$book->title, $book->author, $book->category, $book->unit_price, $book->availability_status]);
            }
            fclose($file);
        }, 'book_inventory_report.csv', ['Content-Type' => 'text/csv']);
    }
}
