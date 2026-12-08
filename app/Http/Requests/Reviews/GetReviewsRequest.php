<?php

namespace App\Http\Requests\Reviews;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetReviewsRequest extends FormRequest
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
             * Поле и направление сортировки (created_at, -created_at, rating, -rating)
             *
             * @example -rating
             */
            'sort' => [
                'nullable',
                'string',
                Rule::in([
                    'created_at',
                    '-created_at',
                    'rating',
                    '-rating',
                ]),
            ],
        ];
    }
}
