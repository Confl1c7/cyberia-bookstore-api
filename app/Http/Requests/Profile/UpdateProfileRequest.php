<?php

namespace App\Http\Requests\Profile;

use App\DTOs\Api\V1\Users\ProfileUpdateDTO;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации обновления имени и фамилии профиля.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            /**
             * Имя пользователя.
             *
             * @example Иван
             */
            'first_name' => [
                'nullable',
                'string',
                'max:100',
            ],
            /**
             * Фамилия пользователя.
             *
             * @example Петров
             */
            'last_name' => [
                'nullable',
                'string',
                'max:100',
            ],
        ];
    }

    public function toDto(): ProfileUpdateDTO
    {
        return ProfileUpdateDTO::fromArray($this->validated());
    }

    protected function prepareForValidation(): void
    {
        $normalized = [];

        if ($this->has('first_name')) {
            $firstName = trim((string)$this->input('first_name'));
            $normalized['first_name'] = $firstName !== '' ? $firstName : null;
        }

        if ($this->has('last_name')) {
            $lastName = trim((string)$this->input('last_name'));
            $normalized['last_name'] = $lastName !== '' ? $lastName : null;
        }

        $this->merge($normalized);
    }
}
