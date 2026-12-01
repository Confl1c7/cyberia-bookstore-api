<?php

namespace App\Http\Controllers\Api\V1\Profile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Users\UserResource;
use Illuminate\Http\Request;

/**
 * @tags Профиль
 */
final class ShowProfileController extends Controller
{
    /**
     * Получить данные профиля текущего пользователя.
     */
    public function __invoke(Request $request): UserResource
    {
        return UserResource::make($request->user());
    }
}
