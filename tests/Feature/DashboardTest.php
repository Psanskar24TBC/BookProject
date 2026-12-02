<?php

use App\Models\Book;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard with catalog metrics', function () {
    $user = User::factory()->create();
    Book::factory()->create([
        'title' => 'Clean Code',
        'genre' => 'Programming',
        'price' => '40.00',
    ]);
    Book::factory()->create([
        'title' => 'Refactoring',
        'genre' => 'Programming',
        'price' => '60.00',
    ]);
    Book::factory()->create([
        'title' => 'Dune',
        'genre' => 'Science Fiction',
        'price' => '20.00',
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('canManageBooks', false)
            ->where('stats.totalBooks', 3)
            ->where('stats.totalGenres', 2)
            ->where('stats.averagePrice', 40)
            ->where('stats.totalValue', 120)
            ->where('stats.totalUsers', 1)
            ->has('recentBooks', 3)
            ->where('genreBreakdown.0.genre', 'Programming')
            ->where('genreBreakdown.0.count', 2)
            ->where('genreBreakdown.1.genre', 'Science Fiction')
            ->where('genreBreakdown.1.count', 1)
        );
});
