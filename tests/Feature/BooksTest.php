<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('returns paginated list of books publicly with status 200', function () {
    Book::factory()->count(3)->create();

    $response = $this->getJson('/api/v1/books');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'price',
                    'published_year',
                    'author',
                    'genres',
                ],
            ],
            'links',
            'meta' => [
                'current_page',
                'last_page',
                'per_page',
                'total',
            ],
        ]);
});

it('filters books by author_id', function () {
    $targetAuthor = Author::factory()->create();
    $otherAuthor = Author::factory()->create();

    $targetBooks = Book::factory()->count(2)->create([
        'author_id' => $targetAuthor->id,
    ]);

    Book::factory()->count(3)->create([
        'author_id' => $otherAuthor->id,
    ]);

    $response = $this->getJson('/api/v1/books?author_id=' . $targetAuthor->id);

    $response->assertOk()
        ->assertJsonCount(2, 'data');

    $returnedIds = collect($response->json('data'))->pluck('id')->all();
    expect($returnedIds)->toEqualCanonicalizing($targetBooks->pluck('id')->all());
});

it('forbids unauthenticated user from adding book to favorites', function () {
    $book = Book::factory()->create();

    $this->postJson('/api/v1/favorites/' . $book->id)
        ->assertUnauthorized();
});

it('allows authenticated user to add book to favorites', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();

    Sanctum::actingAs($user);

    $this->postJson('/api/v1/favorites/' . $book->id)
        ->assertOk()
        ->assertJsonStructure([
            'data' => ['message'],
        ]);

    $this->assertDatabaseHas('favorites', [
        'user_id' => $user->id,
        'book_id' => $book->id,
    ]);
});
