<?php

namespace App\Repositories\Catalog;

use App\DTOs\Api\V1\Catalog\BookFilterDTO;
use App\Models\Book;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class BookRepository
{
    /**
     * @return LengthAwarePaginator<int, Book>
     */
    public function paginateCatalog(
        BookFilterDTO $filters,
        ?int $userId = null,
        int $perPage = 15,
    ): LengthAwarePaginator {
        return Book::query()
            ->with(['author.media', 'genres', 'media'])
            ->withRatingStats()
            ->withFavoriteFlag($userId)
            ->applyFilters($filters)
            ->applySort($filters->sort)
            ->paginate($perPage);
    }

    public function getByIdWithRelations(int $id, ?int $userId = null): Book
    {
        return Book::query()
            ->with(['author.media', 'genres', 'media'])
            ->withRatingStats()
            ->withFavoriteFlag($userId)
            ->findOrFail($id);
    }

    /**
     * @return LengthAwarePaginator<int, Book>
     */
    public function paginateUserFavorites(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Book::query()
            ->select('books.*')
            ->join('favorites', 'favorites.book_id', '=', 'books.id')
            ->where('favorites.user_id', $user->id)
            ->with(['author.media', 'genres', 'media'])
            ->withRatingStats()
            ->withFavoriteFlag($user->id)
            ->orderByDesc('favorites.created_at')
            ->orderByDesc('favorites.id')
            ->paginate($perPage);
    }
}
