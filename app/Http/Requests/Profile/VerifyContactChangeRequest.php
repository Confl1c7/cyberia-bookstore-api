<?php

namespace App\Http\Requests\Profile;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

final class VerifyContactChangeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации подтверждения смены контакта кодом.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            /**
             * Новый email или номер телефона, на который был запрошен код.
             *
             * @example new-user@example.com
             */
            'contact' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $isEmail = filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
                    $isPhone = preg_match('/^\+[1-9]\d{9,14}$/', (string)$value) === 1;

                    if (!$isEmail && !$isPhone) {
                        $fail('Укажите корректный email или номер телефона.');
                    }
                },
            ],
            /**
             * Четырёхзначный код подтверждения.
             *
             * @example 1234
             */
            'code' => [
                'required',
                'string',
                'digits:4',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'contact.required' => 'Укажите новый email или номер телефона.',
            'code.required' => 'Введите код подтверждения.',
            'code.digits' => 'Код подтверждения должен состоять из 4 цифр.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('contact')) {
            $contact = trim((string)$this->input('contact'));

            if (str_contains($contact, '@')) {
                $contact = mb_strtolower($contact);
            } else {
                $contact = preg_replace('/[^\d+]/', '', $contact) ?? '';

                if (str_starts_with($contact, '8') && strlen($contact) === 11) {
                    $contact = '+7' . substr($contact, 1);
                }
            }

            $this->merge(['contact' => $contact]);
        }

        if ($this->has('code')) {
            $this->merge([
                'code' => trim((string)$this->input('code')),
            ]);
        }
    }
}
