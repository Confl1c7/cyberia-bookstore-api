<?php

namespace App\Http\Controllers\Api\V1\Reviews;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reviews\GetReviewsRequest;
use App\Http\Resources\Reviews\ReviewResource;
use App\Models\Book;
use App\Repositories\Reviews\ReviewRepository;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @tags Отзывы
 */
final class ReviewIndexController extends Controller
{
    public function __construct(
        private readonly ReviewRepository $reviewRepository,
    ) {
    }

    /**
     * Список отзывов на книгу
     */
    public function __invoke(GetReviewsRequest $request, Book $book): AnonymousResourceCollection
    {
        $reviews = $this->reviewRepository->paginateByBook(
            $book,
            $request->validated('sort'),
        );

        return ReviewResource::collection($reviews);
    }
}
