<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

final class VerificationService
{
    private const int CODE_TTL_SECONDS = 300;

    private const int COOLDOWN_SECONDS = 60;

    private const int MAX_ATTEMPTS = 5;

    public function sendCode(string $contact): void
    {
        $cooldownKey = $this->cooldownKey($contact);

        if (Cache::has($cooldownKey)) {
            throw new HttpResponseException(
                response()->json([
                    'message' => 'Новый код можно запросить не чаще одного раза в минуту.',
                ], Response::HTTP_TOO_MANY_REQUESTS)
            );
        }

        $code = (string)random_int(1000, 9999);

        Cache::put($this->codeKey($contact), [
            'code' => $code,
            'attempts' => 0,
        ], self::CODE_TTL_SECONDS);

        Cache::put($cooldownKey, true, self::COOLDOWN_SECONDS);

        Log::info("Код подтверждения для {$contact}: {$code}");
    }

    public function verifyCode(string $contact, string $code): array
    {
        $codeKey = $this->codeKey($contact);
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

        Cache::forget($codeKey);
        Cache::forget($this->cooldownKey($contact));

        $user = $this->findOrCreateUser($contact);
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    private function findOrCreateUser(string $contact): User
    {
        $field = filter_var($contact, FILTER_VALIDATE_EMAIL) !== false ? 'email' : 'phone';

        return User::query()->firstOrCreate([
            $field => $contact,
        ]);
    }

    private function codeKey(string $contact): string
    {
        return 'auth:code:' . sha1($contact);
    }

    private function cooldownKey(string $contact): string
    {
        return 'auth:cooldown:' . sha1($contact);
    }
}
