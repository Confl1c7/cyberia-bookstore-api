<?php

namespace App\Services\Auth;

use App\Contracts\CodeSenderInterface;
use App\ValueObjects\VerificationCodeData;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

final class VerificationCodeManager
{
    public function __construct(
        private readonly CodeSenderInterface $codeSender,
    ) {
    }

    public function send(string $scope, string $contact): void
    {
        $cooldownKey = $this->cooldownKey($scope);

        if (Cache::has($cooldownKey)) {
            throw new HttpResponseException(
                response()->json([
                    'message' => __('messages.auth.cooldown'),
                ], Response::HTTP_TOO_MANY_REQUESTS)
            );
        }

        $ttlSeconds = (int) config('verification.ttl_seconds', 300);
        $cooldownSeconds = (int) config('verification.cooldown_seconds', 60);

        $data = new VerificationCodeData(
            code: (string) random_int(1000, 9999),
            attempts: 0,
        );

        Cache::put($this->codeKey($scope), $data->toArray(), $ttlSeconds);
        Cache::put($cooldownKey, true, $cooldownSeconds);

        $this->codeSender->send($contact, $data->code);
    }

    public function verify(string $scope, string $code): void
    {
        $codeKey = $this->codeKey($scope);
        $rawData = Cache::get($codeKey);

        if (!is_array($rawData)) {
            throw ValidationException::withMessages([
                'code' => [__('messages.auth.code_expired')],
            ]);
        }

        $data = VerificationCodeData::fromArray($rawData);
        $maxAttempts = (int) config('verification.max_attempts', 5);
        $ttlSeconds = (int) config('verification.ttl_seconds', 300);

        if ($data->attempts >= $maxAttempts) {
            Cache::forget($codeKey);

            throw ValidationException::withMessages([
                'code' => [__('messages.auth.too_many_attempts')],
            ]);
        }

        if (!hash_equals($data->code, $code)) {
            $updated = $data->incrementAttempts();

            if ($updated->attempts >= $maxAttempts) {
                Cache::forget($codeKey);

                throw ValidationException::withMessages([
                    'code' => [__('messages.auth.too_many_attempts_cancelled')],
                ]);
            }

            Cache::put($codeKey, $updated->toArray(), $ttlSeconds);

            throw ValidationException::withMessages([
                'code' => [__('messages.auth.code_incorrect')],
            ]);
        }

        Cache::forget($codeKey);
        Cache::forget($this->cooldownKey($scope));
    }

    private function codeKey(string $scope): string
    {
        return $scope . ':code';
    }

    private function cooldownKey(string $scope): string
    {
        return $scope . ':cooldown';
    }
}
