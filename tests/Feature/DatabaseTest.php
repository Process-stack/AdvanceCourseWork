<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_sample_data_only_once(): void
    {
        config(['library.seed_password' => 'testing-only-password']);

        $this->seed();
        $this->seed();

        $this->assertSame(2, User::count());
        $this->assertSame(5, Book::count());
    }

    public function test_a_borrowed_copy_is_not_available(): void
    {
        config(['library.seed_password' => 'testing-only-password']);
        $this->seed();
        $book = Book::where('title', 'Clean Code')->first();

        Loan::create([
            'user_id' => User::first()->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_at' => now()->addDays(config('library.loan_days')),
        ]);

        $this->assertSame(2, $book->availableCopies());
    }
}
