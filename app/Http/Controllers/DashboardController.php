<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the application dashboard with catalog metrics.
     */
    public function __invoke(Request $request): Response
    {
        $aggregates = Book::query()
            ->selectRaw('COUNT(*) as total_books, COUNT(DISTINCT genre) as total_genres, COALESCE(AVG(price), 0) as average_price, COALESCE(SUM(price), 0) as total_value')
            ->first();

        $genreBreakdown = Book::query()
            ->selectRaw('genre, COUNT(*) as book_count')
            ->groupBy('genre')
            ->orderByDesc('book_count')
            ->orderBy('genre')
            ->limit(5)
            ->get()
            ->map(fn (Book $row): array => [
                'genre' => $row->genre,
                'count' => (int) $row->getAttribute('book_count'),
            ])
            ->values()
            ->all();

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalBooks' => (int) ($aggregates?->getAttribute('total_books') ?? 0),
                'totalGenres' => (int) ($aggregates?->getAttribute('total_genres') ?? 0),
                'averagePrice' => round((float) ($aggregates?->getAttribute('average_price') ?? 0), 2),
                'totalValue' => round((float) ($aggregates?->getAttribute('total_value') ?? 0), 2),
                'totalUsers' => User::query()->count(),
            ],
            'recentBooks' => Book::query()->latest()->limit(5)->get(),
            'genreBreakdown' => $genreBreakdown,
            'canManageBooks' => $request->user()?->can('create', Book::class) ?? false,
        ]);
    }
}
