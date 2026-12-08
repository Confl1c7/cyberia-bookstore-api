<?php

namespace App\Http\Controllers\Api\V1\Reviews;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reviews\VoteReviewRequest;
use App\Http\Resources\Reviews\ReviewResource;
use App\Models\Review;
use App\Models\User;
use App\Repositories\Reviews\ReviewRepository;
use App\Services\Reviews\ReviewService;

/**
 * @tags Отзывы
 */
final class ReviewVoteController extends Controller
{
    public function __construct(
        private readonly ReviewService $reviewService,
        private readonly ReviewRepository $reviewRepository,
    ) {
    }

    /**
     * Проголосовать за полезность отзыва
     */
    public function __invoke(VoteReviewRequest $request, Review $review): ReviewResource
    {
        /** @var User $user */
        $user = $request->user();

        $this->reviewService->vote($user, $review, $request->validated('vote'));
        $updatedReview = $this->reviewRepository->getWithHelpfulness($review);

        return ReviewResource::make($updatedReview);
    }
}
