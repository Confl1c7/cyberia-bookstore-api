<?php

namespace App\Http\Controllers\Api\V1\Reviews;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reviews\StoreReviewRequest;
use App\Http\Resources\Reviews\ReviewResource;
use App\Models\Book;
use App\Models\User;
use App\Repositories\Reviews\ReviewRepository;
use App\Services\Reviews\ReviewService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * @tags Отзывы
 */
final class ReviewStoreController extends Controller
{
    public function __construct(
        private readonly ReviewService $reviewService,
        private readonly ReviewRepository $reviewRepository,
    ) {
    }

    /**
     * Добавить отзыв на книгу
     */
    public function __invoke(StoreReviewRequest $request, Book $book): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $review = $this->reviewService->create($user, $book, $request->toDto());
        $reviewWithStats = $this->reviewRepository->getWithHelpfulness($review);

        return ReviewResource::make($reviewWithStats)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
