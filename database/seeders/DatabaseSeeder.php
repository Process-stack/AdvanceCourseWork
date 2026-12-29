<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

// Sample data for development and the demo. Safe to run more than once.
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('library.seed_password');

        if (strlen((string) $password) < 8) {
            throw new RuntimeException('Set SEED_PASSWORD (8+ characters) in your .env file first.');
        }

        $accounts = [
            ['Demo Librarian', 'librarian@libratrack.test', User::LIBRARIAN],
            ['Demo Member', 'member@libratrack.test', User::MEMBER],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            // forceFill is needed because 'role' cannot be set from a form.
            $user->forceFill(['name' => $name, 'password' => $password, 'role' => $role])->save();
        }

        $books = [
            'Programming' => [['Clean Code', 'Robert C. Martin', 3], ['The Pragmatic Programmer', 'Andrew Hunt', 2]],
            'Science' => [['A Brief History of Time', 'Stephen Hawking', 1]],
            'History' => [['Sapiens', 'Yuval Noah Harari', 2]],
            'Fiction' => [['Animal Farm', 'George Orwell', 2]],
        ];

        foreach ($books as $categoryName => $list) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($list as [$title, $author, $quantity]) {
                Book::firstOrCreate(
                    ['title' => $title],
                    ['category_id' => $category->id, 'author' => $author, 'quantity' => $quantity],
                );
            }
        }
    }
}
