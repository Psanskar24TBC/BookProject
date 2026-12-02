<?php

use App\Models\Book;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

describe('authentication and authorization', function () {
    test('unauthenticated guests are redirected to login when visiting books', function () {
        $this->get(route('books.index'))
            ->assertRedirect(route('login'));
    });

    test('unverified users can access books directly without two-step email verification', function () {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('books.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Books/Index')
                ->where('canManageBooks', false)
            );
    });

    test('forbids regular users from storing a book', function () {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('books.store'), [
                'title' => 'Test Book',
                'author' => 'Author',
                'isbn' => '9780000000001',
                'genre' => 'Fiction',
                'published_year' => 2020,
                'price' => '19.99',
            ])
            ->assertForbidden();

        $this->assertDatabaseEmpty('books');
    });

    test('forbids regular users from updating a book', function () {
        $user = User::factory()->create();
        $book = Book::factory()->create(['title' => 'Original Title']);

        $this->actingAs($user)
            ->put(route('books.update', $book), [
                'title' => 'Updated Book',
                'author' => 'Author',
                'isbn' => $book->isbn,
                'genre' => 'Fiction',
                'published_year' => 2020,
                'price' => '19.99',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Original Title',
        ]);
    });

    test('forbids regular users from deleting a book', function () {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        $this->actingAs($user)
            ->delete(route('books.destroy', $book))
            ->assertForbidden();

        $this->assertModelExists($book);
    });
});

describe('index', function () {
    test('renders the books index page for admins with management enabled and latest ordering', function () {
        $admin = User::factory()->admin()->create();
        $olderBook = Book::factory()->create([
            'title' => 'Clean Code',
            'created_at' => '2026-01-01 10:00:00',
        ]);
        $newerBook = Book::factory()->create([
            'title' => 'Refactoring',
            'created_at' => '2026-01-02 10:00:00',
        ]);

        $response = $this->actingAs($admin)->get(route('books.index'));

        $response->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Books/Index')
                ->where('canManageBooks', true)
                ->has('books', 2)
                ->where('books.0.id', $newerBook->id)
                ->where('books.0.title', 'Refactoring')
                ->where('books.1.id', $olderBook->id)
                ->where('books.1.title', 'Clean Code')
            );
    });
});

describe('store', function () {
    test('stores a new book in the database for admins and redirects to the books index', function () {
        $admin = User::factory()->admin()->create();
        $payload = [
            'title' => 'Domain-Driven Design',
            'author' => 'Eric Evans',
            'isbn' => '9780321125217',
            'genre' => 'Software Engineering',
            'published_year' => 2003,
            'price' => '54.99',
        ];

        $response = $this->actingAs($admin)->post(route('books.store'), $payload);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', $payload);
    });

    test('rejects an empty payload when required book fields are missing', function () {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('books.index'))
            ->post(route('books.store'), []);

        $response->assertRedirect(route('books.index'))
            ->assertSessionHasErrors([
                'title' => 'The title field is required.',
                'author' => 'The author field is required.',
                'isbn' => 'The isbn field is required.',
                'genre' => 'The genre field is required.',
                'published_year' => 'The published year field is required.',
                'price' => 'The price field is required.',
            ]);
        $this->assertDatabaseEmpty('books');
    });

    test('rejects a duplicate isbn when another book already uses it', function () {
        $admin = User::factory()->admin()->create();
        Book::factory()->create(['isbn' => '9780132350884']);

        $response = $this->actingAs($admin)
            ->from(route('books.index'))
            ->post(route('books.store'), [
                'title' => 'Another Book',
                'author' => 'Jane Doe',
                'isbn' => '9780132350884',
                'genre' => 'Programming',
                'published_year' => 2024,
                'price' => '29.99',
            ]);

        $response->assertRedirect(route('books.index'))
            ->assertSessionHasErrors([
                'isbn' => 'The isbn has already been taken.',
            ]);
        $this->assertDatabaseCount('books', 1);
    });
});

describe('update', function () {
    test('updates an existing book details and author for admins while allowing its own isbn', function () {
        $admin = User::factory()->admin()->create();
        $book = Book::factory()->create([
            'title' => 'Refactoring (1st Edition)',
            'author' => 'M. Fowler',
            'isbn' => '9780134757599',
            'genre' => 'Programming',
            'published_year' => 1999,
            'price' => '44.99',
        ]);

        $payload = [
            'title' => 'Refactoring (2nd Edition)',
            'author' => 'Martin Fowler',
            'isbn' => '9780134757599',
            'genre' => 'Software Engineering',
            'published_year' => 2018,
            'price' => '54.99',
        ];

        $response = $this->actingAs($admin)->put(route('books.update', $book), $payload);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            ...$payload,
        ]);
    });

    test('rejects updating a book with an isbn that belongs to another book', function () {
        $admin = User::factory()->admin()->create();
        Book::factory()->create(['isbn' => '9780132350884']);
        $bookToUpdate = Book::factory()->create([
            'title' => 'Original Title',
            'isbn' => '9780134757599',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('books.index'))
            ->put(route('books.update', $bookToUpdate), [
                'title' => 'Updated Title',
                'author' => 'Martin Fowler',
                'isbn' => '9780132350884',
                'genre' => 'Programming',
                'published_year' => 2018,
                'price' => '54.99',
            ]);

        $response->assertRedirect(route('books.index'))
            ->assertSessionHasErrors([
                'isbn' => 'The isbn has already been taken.',
            ]);
        $this->assertDatabaseHas('books', [
            'id' => $bookToUpdate->id,
            'title' => 'Original Title',
            'isbn' => '9780134757599',
        ]);
    });
});

describe('destroy', function () {
    test('deletes a book from the database for admins and redirects to the books index', function () {
        $admin = User::factory()->admin()->create();
        $book = Book::factory()->create();

        $response = $this->actingAs($admin)->delete(route('books.destroy', $book));

        $response->assertRedirect(route('books.index'));
        $this->assertModelMissing($book);
    });
});
