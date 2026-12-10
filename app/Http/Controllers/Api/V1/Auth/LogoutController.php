<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Common\MessageResource;
use Illuminate\Http\Request;

/**
 * @tags Аутентификация
 */
final class LogoutController extends Controller
{
    /**
     * Выйти из системы.
     *
     * Аннулирует текущий токен доступа авторизованного пользователя.
     */
    public function __invoke(Request $request): MessageResource
    {
        $request->user()?->currentAccessToken()?->delete();

        return MessageResource::make(__('messages.auth.logged_out'));
    }
}
