<?php

namespace App\Services\Auth;

use App\Enums\SocialProvider;
use App\Models\SocialAccount;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\AbstractProvider;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class SocialAuthService
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {
    }

    public function getRedirectUrl(SocialProvider $provider): string
    {
        return $this->driver($provider)
            ->redirect()
            ->getTargetUrl();
    }

    /**
     * @return array{user: User, token: string}
     */
    public function handleCallback(SocialProvider $provider): array
    {
        try {
            $socialUser = $this->driver($provider)->user();
        } catch (Throwable) {
            throw new HttpResponseException(
                response()->json([
                    'message' => __('messages.auth.social_failed'),
                ], Response::HTTP_UNPROCESSABLE_ENTITY)
            );
        }

        $user = DB::transaction(fn(): User => $this->resolveUser($provider, $socialUser));
        $token = $user->createToken('auth_token')->plainTextToken;

        $loginContact = $user->email ?? ($provider->value . ':' . $socialUser->getId());
        $this->auditLogger->logLogin($user, $loginContact);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    private function resolveUser(SocialProvider $provider, SocialiteUser $socialUser): User
    {
        $providerId = (string) $socialUser->getId();

        $existingAccount = SocialAccount::query()
            ->where('provider', $provider->value)
            ->where('provider_id', $providerId)
            ->first();

        if ($existingAccount !== null) {
            /** @var User $user */
            $user = $existingAccount->user;

            return $user;
        }

        $email = $socialUser->getEmail();
        $user = $email !== null && $email !== ''
            ? User::query()->where('email', $email)->first()
            : null;

        if ($user === null) {
            [$firstName, $lastName] = $this->extractNames($socialUser->getName());

            $user = User::query()->create([
                'email' => $email,
                'first_name' => $firstName,
                'last_name' => $lastName,
            ]);
        }

        SocialAccount::query()->create([
            'user_id' => $user->id,
            'provider' => $provider->value,
            'provider_id' => $providerId,
        ]);

        return $user;
    }

    private function driver(SocialProvider $provider): AbstractProvider
    {
        /** @var AbstractProvider $driver */
        $driver = Socialite::driver($provider->value);

        return $driver->stateless();
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function extractNames(?string $fullName): array
    {
        if ($fullName === null || trim($fullName) === '') {
            return [null, null];
        }

        $parts = preg_split('/\s+/', trim($fullName), 2) ?: [];

        return [
            $parts[0] ?? null,
            $parts[1] ?? null,
        ];
    }
}
