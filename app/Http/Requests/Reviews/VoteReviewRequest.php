<?php

namespace App\Http\Requests\Reviews;

use App\Enums\ReviewVoteType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class VoteReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            /**
             * Значение голоса (up или down)
             *
             * @example up
             */
            'vote' => [
                'required',
                'string',
                Rule::enum(ReviewVoteType::class),
            ],
        ];
    }

    public function vote(): ReviewVoteType
    {
        return $this->enum('vote', ReviewVoteType::class) ?? ReviewVoteType::Up;
    }
}
