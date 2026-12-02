<!DOCTYPE html>
<html>
<head>
    <title>Book Inventory Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2>Bookstore Inventory Report</h2>
    <p>Generated on: {{ now()->format('F d, Y h:i A') }}</p>
    <table>
        <thead>
            <tr><th>Title</th><th>Author</th><th>Category</th><th>Price</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->category }}</td>
                <td>₱{{ number_format($book->unit_price, 2) }}</td>
                <td>{{ $book->availability_status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
