<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Enums\SocialProvider;
use App\Http\Controllers\Controller;
use App\Services\Auth\SocialAuthService;
use Illuminate\Http\JsonResponse;

/**
 * @tags Авторизация
 */
final class SocialRedirectController extends Controller
{
    public function __construct(
        private readonly SocialAuthService $socialAuthService,
    ) {
    }

    /**
     * Получить URL для входа через OAuth-провайдер
     */
    public function __invoke(SocialProvider $provider): JsonResponse
    {
        return response()->json([
            'data' => [
                'url' => $this->socialAuthService->getRedirectUrl($provider),
            ],
        ]);
    }
}
