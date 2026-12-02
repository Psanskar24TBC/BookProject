<?php

use App\Models\Book;
use App\Models\User;

test('both admins and regular users can view books', function () {
    $admin = User::factory()->admin()->make();
    $user = User::factory()->make();
    $book = Book::factory()->make();

    expect($admin->can('viewAny', Book::class))->toBeTrue()
        ->and($admin->can('view', $book))->toBeTrue()
        ->and($user->can('viewAny', Book::class))->toBeTrue()
        ->and($user->can('view', $book))->toBeTrue();
});

test('only admins can create, update, and delete books', function () {
    $admin = User::factory()->admin()->make();
    $user = User::factory()->make();
    $book = Book::factory()->make();

    expect($admin->can('create', Book::class))->toBeTrue()
        ->and($admin->can('update', $book))->toBeTrue()
        ->and($admin->can('delete', $book))->toBeTrue();

    expect($user->can('create', Book::class))->toBeFalse()
        ->and($user->can('update', $book))->toBeFalse()
        ->and($user->can('delete', $book))->toBeFalse();
});
