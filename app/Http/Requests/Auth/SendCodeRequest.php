<?php

namespace App\Http\Requests\Auth;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

final class SendCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации запроса на отправку одноразового кода.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            /**
             * Email или номер телефона пользователя в международном формате.
             *
             * @example user@example.com
             */
            'contact' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $isEmail = filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
                    $isPhone = preg_match('/^\+[1-9]\d{9,14}$/', (string)$value) === 1;

                    if (!$isEmail && !$isPhone) {
                        $fail('Укажите корректный email или номер телефона в международном формате (например, +79991234567).');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'contact.required' => 'Укажите email или номер телефона.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (!$this->has('contact')) {
            return;
        }

        $contact = trim((string)$this->input('contact'));

        if (str_contains($contact, '@')) {
            $this->merge([
                'contact' => mb_strtolower($contact),
            ]);

            return;
        }

        $normalizedPhone = preg_replace('/[^\d+]/', '', $contact) ?? '';

        if (str_starts_with($normalizedPhone, '8') && strlen($normalizedPhone) === 11) {
            $normalizedPhone = '+7' . substr($normalizedPhone, 1);
        }

        $this->merge([
            'contact' => $normalizedPhone,
        ]);
    }
}
