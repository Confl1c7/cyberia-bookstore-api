<?php

namespace App\Http\Requests\Reviews;

use App\Enums\ReviewSort;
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
                Rule::enum(ReviewSort::class),
            ],
        ];
    }

    public function sort(): ReviewSort
    {
        return $this->enum('sort', ReviewSort::class) ?? ReviewSort::Newest;
    }
}
