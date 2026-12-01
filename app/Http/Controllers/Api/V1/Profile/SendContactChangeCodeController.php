<?php

namespace App\Http\Controllers\Api\V1\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\SendContactChangeCodeRequest;
use App\Http\Resources\Common\MessageResource;
use App\Models\User;
use App\Services\Users\ProfileService;

/**
 * @tags Профиль
 */
final class SendContactChangeCodeController extends Controller
{
    /**
     * Запросить код для смены email или телефона.
     *
     * Проверяет уникальность нового контакта и отправляет 4-значный код подтверждения. Сам контакт в профиле изменится только после ввода кода.
     */
    public function __invoke(
        SendContactChangeCodeRequest $request,
        ProfileService $service,
    ): MessageResource {
        /** @var User $user */
        $user = $request->user();

        $service->sendContactChangeCode($user, $request->validated('contact'));

        return MessageResource::make('Код подтверждения отправлен на новый контакт.');
    }
}
