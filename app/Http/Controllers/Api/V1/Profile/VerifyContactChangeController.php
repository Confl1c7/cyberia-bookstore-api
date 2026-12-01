<?php

namespace App\Http\Controllers\Api\V1\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\VerifyContactChangeRequest;
use App\Http\Resources\Users\UserResource;
use App\Models\User;
use App\Services\Users\ProfileService;

/**
 * @tags Профиль
 */
final class VerifyContactChangeController extends Controller
{
    /**
     * Подтвердить смену email или телефона кодом.
     *
     * Проверяет 4-значный код и обновляет email или номер телефона в профиле текущего пользователя.
     */
    public function __invoke(
        VerifyContactChangeRequest $request,
        ProfileService $service,
    ): UserResource {
        /** @var User $user */
        $user = $request->user();

        $updatedUser = $service->verifyContactChange(
            $user,
            $request->validated('contact'),
            $request->validated('code'),
        );

        return UserResource::make($updatedUser);
    }
}
