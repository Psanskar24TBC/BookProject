<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Book::class);

        return Inertia::render('Books/Index', [
            'books' => Book::query()->latest()->get(),
            'canManageBooks' => $request->user()?->can('create', Book::class) ?? false,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request): RedirectResponse
    {
        Book::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Book added.')]);

        return to_route('books.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $book->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Book updated.')]);

        return to_route('books.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('delete', $book);

        $book->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Book deleted.')]);

        return to_route('books.index');
    }
}
