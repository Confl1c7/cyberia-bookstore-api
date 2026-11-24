<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Common\MessageResource;
use Illuminate\Http\Request;

final class LogoutController extends Controller
{
    public function __invoke(Request $request): MessageResource
    {
        $request->user()?->currentAccessToken()?->delete();

        return MessageResource::make('Вы успешно вышли из системы.');
    }
}
