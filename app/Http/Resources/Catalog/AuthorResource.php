<?php

namespace App\Http\Resources\Catalog;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Author
 */
final class AuthorResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     last_name: string,
     *     first_name: string,
     *     middle_name: string|null,
     *     birth_date: string|null,
     *     biography: string|null,
     *     books_count?: int,
     *     latest_book_year: int|null,
     *     books?: array<int, array<string, mixed>>
     * }
     */
    public function toArray(Request $request): array
    {
        $latestBookYear = $this->resource->getAttribute('books_max_published_year');

        return [
            'id' => $this->id,
            'last_name' => $this->last_name,
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'birth_date' => $this->birth_date?->toDateString(),
            'biography' => $this->biography,
            'books_count' => $this->whenCounted('books'),
            'latest_book_year' => is_numeric($latestBookYear) ? (int)$latestBookYear : null,
            'books' => $this->whenLoaded('books', fn() => $this->books->map(fn(Book $book) => [
                'id' => $book->id,
                'title' => $book->title,
                'description' => $book->description,
                'published_year' => $book->published_year,
                'price' => $book->price,
                'old_price' => $book->old_price,
                'genres' => $book->relationLoaded('genres')
                    ? GenreResource::collection($book->genres)
                    : [],
            ])->all()),
        ];
    }
}
