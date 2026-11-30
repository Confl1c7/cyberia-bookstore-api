<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SendCodeRequest;
use App\Http\Resources\Common\MessageResource;
use App\Services\Auth\VerificationService;

/**
 * @tags Аутентификация
 */
final class SendVerificationCodeController extends Controller
{
    /**
     * Отправить одноразовый код подтверждения.
     *
     * Генерирует 4-значный код со сроком действия 5 минут. Повторный запрос на тот же контакт доступен не чаще одного раза в минуту.
     */
    public function __invoke(
        SendCodeRequest $request,
        VerificationService $service,
    ): MessageResource {
        $service->sendCode($request->validated('contact'));

        return MessageResource::make('Код подтверждения отправлен.');
    }
}
