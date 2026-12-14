<?php

namespace App\Services\Auth;

use App\Contracts\CodeSenderInterface;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

final class LogCodeSender implements CodeSenderInterface
{
    public function send(string $contact, string $code): void
    {
        if (str_contains($contact, '@')) {
            Mail::to($contact)->queue(
                (new VerificationCodeMail($code))->onQueue('high')
            );

            return;
        }

        Log::info("Код подтверждения для {$contact}: {$code}");
    }
}
