<?php

namespace App\Http\Requests\Reviews;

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
                Rule::in(['up', 'down']),
            ],
        ];
    }
}
