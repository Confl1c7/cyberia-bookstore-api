<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

final class SocialCallbackRequest extends FormRequest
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
             * Одноразовый код авторизации от OAuth-провайдера
             *
             * @example 7482910
             */
            'code' => [
                'required',
                'string',
            ],
        ];
    }
}
