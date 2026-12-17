<?php

namespace App\Services\Auth;

use App\Models\User;

final class VerificationService
{
    public function __construct(
        private readonly VerificationCodeManager $codeManager,
    ) {
    }

    public function sendCode(string $contact): void
    {
        $this->codeManager->send($this->scope($contact), $contact);
    }

    /**
     * @return array{user: User, token: string}
     */
    public function verifyCode(string $contact, string $code): array
    {
        $this->codeManager->verify($this->scope($contact), $code);

        $user = $this->findOrCreateUser($contact);
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    private function findOrCreateUser(string $contact): User
    {
        $field = filter_var($contact, FILTER_VALIDATE_EMAIL) !== false ? 'email' : 'phone';

        return User::query()->firstOrCreate([
            $field => $contact,
        ]);
    }

    private function scope(string $contact): string
    {
        return 'auth:' . sha1($contact);
    }
}
