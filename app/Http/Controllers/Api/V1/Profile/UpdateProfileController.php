<?php

namespace App\Http\Controllers\Api\V1\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\Users\UserResource;
use App\Models\User;
use App\Services\Users\ProfileService;

/**
 * @tags Профиль
 */
final class UpdateProfileController extends Controller
{
    /**
     * Обновить имя и фамилию в профиле.
     *
     * Изменяет только имя и фамилию авторизованного пользователя. Для смены email или телефона используйте отдельные эндпоинты подтверждения контакта.
     */
    public function __invoke(
        UpdateProfileRequest $request,
        ProfileService $service,
    ): UserResource {
        /** @var User $user */
        $user = $request->user();

        $updatedUser = $service->updateProfile($user, $request->toDto());

        return UserResource::make($updatedUser);
    }
}
