<?php

namespace App\Repositories\Catalog;

use App\Models\Book;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class BookRepository
{
    /**
     * @return LengthAwarePaginator<int, Book>
     */
    public function paginateCatalog(int $perPage = 15): LengthAwarePaginator
    {
        return Book::query()
            ->with(['author', 'genres'])
            ->latest('id')
            ->paginate($perPage);
    }

    public function getByIdWithRelations(int $id): Book
    {
        return Book::query()
            ->with(['author', 'genres'])
            ->findOrFail($id);
    }
}
