<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyCodeRequest;
use App\Http\Resources\Auth\AuthTokenResource;
use App\Services\Auth\VerificationService;

final class VerifyCodeController extends Controller
{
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
