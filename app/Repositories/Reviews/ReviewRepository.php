<?php

namespace App\Repositories\Reviews;

use App\Enums\ReviewSort;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class ReviewRepository
{
    /**
     * @return LengthAwarePaginator<int, Review>
     */
    public function paginateByBook(
        Book $book,
        ReviewSort $sort = ReviewSort::Newest,
        int $perPage = 15,
    ): LengthAwarePaginator {
        return Review::query()
            ->where('book_id', $book->id)
            ->with('user')
            ->withSum('votes as helpfulness', 'value')
            ->orderBy($sort->column(), $sort->direction())
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function getWithHelpfulness(Review $review): Review
    {
        return Review::query()
            ->with('user')
            ->withSum('votes as helpfulness', 'value')
            ->findOrFail($review->id);
    }
}
