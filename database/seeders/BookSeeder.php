<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BookSeeder extends Seeder {
    public function run(): void {
        $admin = User::updateOrCreate(
            ['email' => 'admin@bookstore.com'],
            ['name' => 'Admin User', 'password' => Hash::make('admin123')]
        );

        $books = [
            ['The Library at the End of the Road', 'Jane Doe', 'Fiction', 850.00, 'A story about a mysterious library.', 'Available'],
            ['A Map of Quiet Places', 'John Smith', 'Fiction', 920.00, 'Exploring hidden locations.', 'Unavailable'],
            ['Everyday Budgeting for Beginners', 'Alice Johnson', 'Nonfiction', 650.00, 'A guide to saving money.', 'Available'],
            ['A Practical Guide to Urban Gardening', 'Mark Green', 'Nonfiction', 1200.00, 'Growing plants in the city.', 'Unavailable'],
            ['Introduction to Web Development', 'Sarah Lee', 'Academic', 2500.00, 'HTML, CSS, and JS basics.', 'Available'],
            ['Fundamentals of Database Design', 'David Chen', 'Academic', 2800.00, 'Relational database concepts.', 'Unavailable'],
            ['Mia and the Missing Kite', 'Emily White', 'Children\'s Books', 450.00, 'A children\'s adventure story.', 'Available'],
            ['Counting Stars with Lolo', 'Carlos Reyes', 'Children\'s Books', 480.00, 'A bedtime story about stars.', 'Unavailable'],
        ];

        foreach ($books as $b) {
            $admin->books()->create([
                'title' => $b[0], 'author' => $b[1], 'category' => $b[2], 
                'unit_price' => $b[3], 'description' => $b[4], 'availability_status' => $b[5]
            ]);
        }
    }
}
