<?php

namespace App\Services\Users;

use App\DTOs\Api\V1\Users\ProfileUpdateDTO;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

final class ProfileService
{
    private const int CODE_TTL_SECONDS = 300;

    private const int COOLDOWN_SECONDS = 60;

    private const int MAX_ATTEMPTS = 5;

    public function updateProfile(User $user, ProfileUpdateDTO $dto): User
    {
        $user->update([
            'first_name' => $dto->firstName,
            'last_name' => $dto->lastName,
        ]);

        return $user->refresh();
    }

    public function sendContactChangeCode(User $user, string $contact): void
    {
        $cooldownKey = $this->cooldownKey($user->id, $contact);

        if (Cache::has($cooldownKey)) {
            throw new HttpResponseException(
                response()->json([
                    'message' => 'Новый код можно запросить не чаще одного раза в минуту.',
                ], Response::HTTP_TOO_MANY_REQUESTS)
            );
        }

        $code = (string)random_int(1000, 9999);

        Cache::put($this->codeKey($user->id, $contact), [
            'code' => $code,
            'attempts' => 0,
        ], self::CODE_TTL_SECONDS);

        Cache::put($cooldownKey, true, self::COOLDOWN_SECONDS);

        Log::info("Код подтверждения смены контакта для пользователя #{$user->id} ({$contact}): {$code}");
    }

    public function verifyContactChange(User $user, string $contact, string $code): User
    {
        $codeKey = $this->codeKey($user->id, $contact);
        $data = Cache::get($codeKey);

        if (!is_array($data)) {
            throw ValidationException::withMessages([
                'code' => ['Код не найден или срок его действия истёк. Запросите новый код.'],
            ]);
        }

        if ($data['attempts'] >= self::MAX_ATTEMPTS) {
            Cache::forget($codeKey);

            throw ValidationException::withMessages([
                'code' => ['Превышено количество неверных попыток. Запросите новый код.'],
            ]);
        }

        if (!hash_equals((string)$data['code'], $code)) {
            $attempts = (int)$data['attempts'] + 1;

            if ($attempts >= self::MAX_ATTEMPTS) {
                Cache::forget($codeKey);

                throw ValidationException::withMessages([
                    'code' => ['Превышено количество неверных попыток. Код аннулирован, запросите новый.'],
                ]);
            }

            Cache::put($codeKey, [
                'code' => $data['code'],
                'attempts' => $attempts,
            ], self::CODE_TTL_SECONDS);

            throw ValidationException::withMessages([
                'code' => ['Неверный код подтверждения.'],
            ]);
        }

        $field = filter_var($contact, FILTER_VALIDATE_EMAIL) !== false ? 'email' : 'phone';

        $isTaken = User::query()
            ->where($field, $contact)
            ->whereKeyNot($user->id)
            ->exists();

        if ($isTaken) {
            throw ValidationException::withMessages([
                'contact' => ['Этот email или номер телефона уже занят другим пользователем.'],
            ]);
        }

        Cache::forget($codeKey);
        Cache::forget($this->cooldownKey($user->id, $contact));

        $user->update([
            $field => $contact,
        ]);

        return $user->refresh();
    }

    private function codeKey(int $userId, string $contact): string
    {
        return 'profile:contact:code:' . $userId . ':' . sha1($contact);
    }

    private function cooldownKey(int $userId, string $contact): string
    {
        return 'profile:contact:cooldown:' . $userId . ':' . sha1($contact);
    }
}
