<?php

namespace App\Services\Reviews;

use App\DTOs\Api\V1\Reviews\StoreReviewDTO;
use App\Enums\ReviewVoteType;
use App\Models\Book;
use App\Models\Review;
use App\Models\ReviewVote;
use App\Models\User;
use Illuminate\Validation\ValidationException;

final class ReviewService
{
    public function create(User $user, Book $book, StoreReviewDTO $dto): Review
    {
        $alreadyExists = Review::query()
            ->where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->exists();

        if ($alreadyExists) {
            throw ValidationException::withMessages([
                'book' => [__('messages.reviews.already_exists')],
            ]);
        }

        return Review::query()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rating' => $dto->rating,
            'text' => $dto->text,
            'pros' => $dto->pros,
            'cons' => $dto->cons,
            'is_anonymous' => $dto->isAnonymous,
        ]);
    }

    public function vote(User $user, Review $review, ReviewVoteType $vote): void
    {
        if ($review->user_id === $user->id) {
            throw ValidationException::withMessages([
                'review' => [__('messages.reviews.self_vote_forbidden')],
            ]);
        }

        $value = $vote->scoreValue();

        $existingVote = ReviewVote::query()
            ->where('user_id', $user->id)
            ->where('review_id', $review->id)
            ->first();

        if ($existingVote !== null && $existingVote->value === $value) {
            $existingVote->delete();

            return;
        }

        ReviewVote::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'review_id' => $review->id,
            ],
            [
                'value' => $value,
            ],
        );
    }
}
