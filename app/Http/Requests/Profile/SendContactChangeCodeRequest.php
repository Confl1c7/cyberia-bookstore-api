<?php

namespace App\Http\Requests\Profile;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

final class SendContactChangeCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации запроса на смену email или телефона.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            /**
             * Новый email или номер телефона в международном формате.
             *
             * @example new-user@example.com
             */
            'contact' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail) use ($userId): void {
                    $contact = (string)$value;
                    $isEmail = filter_var($contact, FILTER_VALIDATE_EMAIL) !== false;
                    $isPhone = preg_match('/^\+[1-9]\d{9,14}$/', $contact) === 1;

                    if (!$isEmail && !$isPhone) {
                        $fail(__('messages.auth.contact_invalid_with_example'));

                        return;
                    }

                    $field = $isEmail ? 'email' : 'phone';

                    $validator = Validator::make(
                        [$field => $contact],
                        [$field => [Rule::unique('users', $field)->ignore($userId)]],
                        [$field . '.unique' => __('messages.profile.contact_taken')],
                    );

                    if ($validator->fails()) {
                        $fail((string)$validator->errors()->first($field));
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
            'contact.required' => __('messages.profile.contact_required'),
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
