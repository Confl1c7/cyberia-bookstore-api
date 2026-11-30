<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyCodeRequest;
use App\Http\Resources\Auth\AuthTokenResource;
use App\Services\Auth\VerificationService;

/**
 * @tags Аутентификация
 */
final class VerifyCodeController extends Controller
{
    /**
     * Подтвердить код и получить токен доступа.
     *
     * Проверяет 4-значный код (до 5 неверных попыток), находит или создаёт пользователя и возвращает Bearer-токен Sanctum.
     */
    public function __invoke(
        VerifyCodeRequest $request,
        VerificationService $service,
    ): AuthTokenResource {
        $result = $service->verifyCode(
            $request->validated('contact'),
            $request->validated('code'),
        );

        return AuthTokenResource::make($result);
    }
}
