<?php

namespace App\Http\Requests\Reviews;

use App\DTOs\Api\V1\Reviews\StoreReviewDTO;
use Illuminate\Foundation\Http\FormRequest;

final class StoreReviewRequest extends FormRequest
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
             * Оценка книги от 1 до 5
             *
             * @example 5
             */
            'rating' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],
            /**
             * Текст отзыва
             *
             * @example Отличная книга, читается на одном дыхании.
             */
            'text' => [
                'required',
                'string',
                'min:3',
                'max:5000',
            ],
            /**
             * Достоинства книги
             *
             * @example Динамичный сюжет, живые персонажи
             */
            'pros' => [
                'nullable',
                'string',
                'max:2000',
            ],
            /**
             * Недостатки книги
             *
             * @example Мягкая обложка
             */
            'cons' => [
                'nullable',
                'string',
                'max:2000',
            ],
            /**
             * Оставить отзыв анонимно
             *
             * @example false
             */
            'is_anonymous' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function toDto(): StoreReviewDTO
    {
        return StoreReviewDTO::fromArray($this->validated());
    }
}
