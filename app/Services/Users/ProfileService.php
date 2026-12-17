<?php

namespace App\Services\Users;

use App\DTOs\Api\V1\Users\ProfileUpdateDTO;
use App\Models\User;
use App\Services\Auth\VerificationCodeManager;
use Illuminate\Validation\ValidationException;

final class ProfileService
{
    public function __construct(
        private readonly VerificationCodeManager $codeManager,
    ) {
    }

    public function updateProfile(User $user, ProfileUpdateDTO $dto): User
    {
        $user->update([
            'first_name' => $dto->firstName,
            'last_name' => $dto->lastName,
        ]);

        return $user->refresh();
    }

    public function sendContactChangeCode(User $user, string $contact): void
    {
        $this->codeManager->send($this->scope($user->id, $contact), $contact);
    }

    public function verifyContactChange(User $user, string $contact, string $code): User
    {
        $this->codeManager->verify($this->scope($user->id, $contact), $code);

        $field = filter_var($contact, FILTER_VALIDATE_EMAIL) !== false ? 'email' : 'phone';

        $isTaken = User::query()
            ->where($field, $contact)
            ->whereKeyNot($user->id)
            ->exists();

        if ($isTaken) {
            throw ValidationException::withMessages([
                'contact' => [__('messages.profile.contact_taken')],
            ]);
        }

        $user->update([
            $field => $contact,
        ]);

        return $user->refresh();
    }

    private function scope(int $userId, string $contact): string
    {
        return 'profile:contact:' . $userId . ':' . sha1($contact);
    }
}
