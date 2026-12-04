<?php

namespace App\Http\Requests\Catalog;

use App\DTOs\Api\V1\Catalog\BookFilterDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetBooksRequest extends FormRequest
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
             * Фильтр по ID автора
             *
             * @example 1
             */
            'author_id' => [
                'nullable',
                'integer',
                'min:1',
            ],
            /**
             * Фильтр по ID жанра
             *
             * @example 2
             */
            'genre_id' => [
                'nullable',
                'integer',
                'min:1',
            ],
            /**
             * Минимальный год издания
             *
             * @example 2000
             */
            'year_from' => [
                'nullable',
                'integer',
                'min:1000',
                'max:2100',
            ],
            /**
             * Максимальный год издания
             *
             * @example 2026
             */
            'year_to' => [
                'nullable',
                'integer',
                'min:1000',
                'max:2100',
            ],
            /**
             * Минимальная цена
             *
             * @example 300
             */
            'price_from' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            /**
             * Максимальная цена
             *
             * @example 1500
             */
            'price_to' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            /**
             * Поле и направление сортировки (created_at, -created_at, price, -price, year, -year)
             *
             * @example -price
             */
            'sort' => [
                'nullable',
                'string',
                Rule::in([
                    'created_at',
                    '-created_at',
                    'price',
                    '-price',
                    'year',
                    '-year',
                ]),
            ],
        ];
    }

    public function toDto(): BookFilterDTO
    {
        return BookFilterDTO::fromArray($this->validated());
    }
}
