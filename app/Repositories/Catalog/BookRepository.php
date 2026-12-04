<?php

namespace App\Repositories\Catalog;

use App\DTOs\Api\V1\Catalog\BookFilterDTO;
use App\Models\Book;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class BookRepository
{
    /**
     * @return LengthAwarePaginator<int, Book>
     */
    public function paginateCatalog(BookFilterDTO $filters, int $perPage = 15): LengthAwarePaginator
    {
        return Book::query()
            ->with(['author', 'genres'])
            ->applyFilters($filters)
            ->applySort($filters->sort)
            ->paginate($perPage);
    }

    public function getByIdWithRelations(int $id): Book
    {
        return Book::query()
            ->with(['author', 'genres'])
            ->findOrFail($id);
    }
}
