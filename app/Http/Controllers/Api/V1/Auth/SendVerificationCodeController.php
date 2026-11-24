<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SendCodeRequest;
use App\Http\Resources\Common\MessageResource;
use App\Services\Auth\VerificationService;

final class SendVerificationCodeController extends Controller
{
    public function __invoke(
        SendCodeRequest $request,
        VerificationService $service,
    ): MessageResource {
        $service->sendCode($request->validated('contact'));

        return MessageResource::make('Код подтверждения отправлен.');
    }
}
