<?php

use App\Enums\SocialProvider;
use App\Models\SocialAccount;
use App\Models\User;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\AbstractProvider;
use Symfony\Component\HttpFoundation\RedirectResponse;

function mockSocialiteUser(string $id, ?string $email, ?string $name = 'Иван Иванов'): void
{
    $socialUser = Mockery::mock(SocialiteUserContract::class);
    $socialUser->shouldReceive('getId')->andReturn($id);
    $socialUser->shouldReceive('getEmail')->andReturn($email);
    $socialUser->shouldReceive('getName')->andReturn($name);

    $provider = Mockery::mock(AbstractProvider::class);
    $provider->shouldReceive('stateless')->andReturnSelf();
    $provider->shouldReceive('user')->andReturn($socialUser);

    Socialite::shouldReceive('driver')
        ->with('yandex')
        ->andReturn($provider);
}

it('returns oauth redirect url for yandex provider', function () {
    config([
        'services.yandex.client_id' => 'test-client-id',
        'services.yandex.client_secret' => 'test-secret',
        'services.yandex.redirect' => 'http://book-store.test',
    ]);

    $provider = Mockery::mock(AbstractProvider::class);
    $provider->shouldReceive('stateless')->andReturnSelf();
    $provider->shouldReceive('redirect')->andReturn(
        new RedirectResponse('https://yandex.ru')
    );

    Socialite::shouldReceive('driver')
        ->with('yandex')
        ->andReturn($provider);

    $response = $this->getJson('/api/v1/auth/yandex/redirect');

    $response->assertOk()
        ->assertJsonPath('data.url', 'https://yandex.ru');
});

it('returns 404 for unsupported oauth provider', function () {
    $this->getJson('/api/v1/auth/unknown/redirect')->assertNotFound();
    $this->postJson('/api/v1/auth/unknown/callback', ['code' => '123'])->assertNotFound();
});

it('creates a new user and social account on first callback and reuses them on subsequent logins', function () {
    mockSocialiteUser('ya-12345', 'yandex-reader@example.com', 'Анна Смирнова');

    $firstResponse = $this->postJson('/api/v1/auth/yandex/callback', [
        'code' => 'one-time-code-1',
    ]);

    $firstResponse->assertOk()
        ->assertJsonStructure([
            'data' => [
                'token',
                'user' => ['id', 'email', 'first_name', 'last_name'],
            ],
        ]);

    $userId = $firstResponse->json('data.user.id');

    expect(User::query()->where('email', 'yandex-reader@example.com')->count())->toBe(1)
        ->and(SocialAccount::query()->where('provider', SocialProvider::Yandex->value)->where('provider_id', 'ya-12345')->count())->toBe(1);

    mockSocialiteUser('ya-12345', 'yandex-reader@example.com', 'Анна Смирнова');

    $secondResponse = $this->postJson('/api/v1/auth/yandex/callback', [
        'code' => 'one-time-code-2',
    ]);

    $secondResponse->assertOk()
        ->assertJsonPath('data.user.id', $userId);

    expect(User::query()->where('email', 'yandex-reader@example.com')->count())->toBe(1)
        ->and(SocialAccount::query()->where('provider', SocialProvider::Yandex->value)->where('provider_id', 'ya-12345')->count())->toBe(1);
});

it('links social account to existing user with matching email', function () {
    $existingUser = User::factory()->create([
        'email' => 'existing@example.com',
    ]);

    mockSocialiteUser('ya-99999', 'existing@example.com', 'Пётр Петров');

    $response = $this->postJson('/api/v1/auth/yandex/callback', [
        'code' => 'one-time-code-3',
    ]);

    $response->assertOk()
        ->assertJsonPath('data.user.id', $existingUser->id);

    expect(User::query()->where('email', 'existing@example.com')->count())->toBe(1)
        ->and(SocialAccount::query()->where('user_id', $existingUser->id)->where('provider_id', 'ya-99999')->exists())->toBeTrue();
});
