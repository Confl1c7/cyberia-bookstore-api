<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Enums\SocialProvider;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SocialCallbackRequest;
use App\Http\Resources\Auth\AuthTokenResource;
use App\Services\Auth\SocialAuthService;

/**
 * @tags Авторизация
 */
final class SocialCallbackController extends Controller
{
    public function __construct(
        private readonly SocialAuthService $socialAuthService,
    ) {
    }

    /**
     * Обменять код OAuth-провайдера на токен доступа
     */
    public function __invoke(SocialCallbackRequest $request, SocialProvider $provider): AuthTokenResource
    {
        $result = $this->socialAuthService->handleCallback($provider);

        return AuthTokenResource::make($result);
    }
}
