<?php

namespace App\Repositories\Reviews;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class ReviewRepository
{
    /**
     * @return LengthAwarePaginator<int, Review>
     */
    public function paginateByBook(Book $book, ?string $sort = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Review::query()
            ->where('book_id', $book->id)
            ->with('user')
            ->withSum('votes as helpfulness', 'value');

        if ($sort === null || $sort === '') {
            $query->orderByDesc('created_at')->orderByDesc('id');
        } else {
            $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
            $field = ltrim($sort, '-');

            $column = match ($field) {
                'rating' => 'rating',
                default => 'created_at',
            };

            $query->orderBy($column, $direction)->orderByDesc('id');
        }

        return $query->paginate($perPage);
    }

    public function getWithHelpfulness(Review $review): Review
    {
        return Review::query()
            ->with('user')
            ->withSum('votes as helpfulness', 'value')
            ->findOrFail($review->id);
    }
}
