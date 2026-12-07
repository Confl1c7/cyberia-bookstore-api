<?php

namespace App\Repositories\Catalog;

use App\Models\Author;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class AuthorRepository
{
    /**
     * @return LengthAwarePaginator<int, Author>
     */
    public function paginateWithBooksInfo(int $perPage = 15): LengthAwarePaginator
    {
        return Author::query()
            ->with('media')
            ->withCount('books')
            ->withMax('books', 'published_year')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate($perPage);
    }

    public function getByIdWithBooks(int $id): Author
    {
        return Author::query()
            ->with('media')
            ->withCount('books')
            ->withMax('books', 'published_year')
            ->with(['books' => fn($query) => $query->with(['genres', 'media'])->orderByDesc('published_year')])
            ->findOrFail($id);
    }
}
