<?php

namespace App\Services\Auth;

use App\Contracts\CodeSenderInterface;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

final class VerificationService
{
    private const int CODE_TTL_SECONDS = 300;

    private const int COOLDOWN_SECONDS = 60;

    private const int MAX_ATTEMPTS = 5;

    public function __construct(
        private readonly CodeSenderInterface $codeSender,
    ) {
    }

    public function sendCode(string $contact): void
    {
        $cooldownKey = $this->cooldownKey($contact);

        if (Cache::has($cooldownKey)) {
            throw new HttpResponseException(
                response()->json([
                    'message' => __('messages.auth.cooldown'),
                ], Response::HTTP_TOO_MANY_REQUESTS)
            );
        }

        $code = (string) random_int(1000, 9999);

        Cache::put($this->codeKey($contact), [
            'code' => $code,
            'attempts' => 0,
        ], self::CODE_TTL_SECONDS);

        Cache::put($cooldownKey, true, self::COOLDOWN_SECONDS);

        $this->codeSender->send($contact, $code);
    }

    public function verifyCode(string $contact, string $code): array
    {
        $codeKey = $this->codeKey($contact);
        $data = Cache::get($codeKey);

        if (!is_array($data)) {
            throw ValidationException::withMessages([
                'code' => [__('messages.auth.code_expired')],
            ]);
        }

        if ($data['attempts'] >= self::MAX_ATTEMPTS) {
            Cache::forget($codeKey);

            throw ValidationException::withMessages([
                'code' => [__('messages.auth.too_many_attempts')],
            ]);
        }

        if (!hash_equals((string) $data['code'], $code)) {
            $attempts = (int) $data['attempts'] + 1;

            if ($attempts >= self::MAX_ATTEMPTS) {
                Cache::forget($codeKey);

                throw ValidationException::withMessages([
                    'code' => [__('messages.auth.too_many_attempts_cancelled')],
                ]);
            }

            Cache::put($codeKey, [
                'code' => $data['code'],
                'attempts' => $attempts,
            ], self::CODE_TTL_SECONDS);

            throw ValidationException::withMessages([
                'code' => [__('messages.auth.code_incorrect')],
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
