<?php

use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

it('sends verification code for a valid contact', function () {
    Mail::fake();

    $response = $this->postJson('/api/v1/auth/send-code', [
        'contact' => 'reader@example.com',
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => ['message'],
        ]);

    Mail::assertQueued(VerificationCodeMail::class);
});

it('returns validation error when contact is empty', function () {
    $response = $this->postJson('/api/v1/auth/send-code', [
        'contact' => '',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['contact']);
});

it('logs in with valid code and returns sanctum token', function () {
    Mail::fake();

    $contact = 'reader@example.com';

    $this->postJson('/api/v1/auth/send-code', [
        'contact' => $contact,
    ])->assertOk();

    $cached = Cache::get('auth:' . sha1($contact) . ':code');
    expect($cached)->toBeArray();

    $response = $this->postJson('/api/v1/auth/verify-code', [
        'contact' => $contact,
        'code' => (string) $cached['code'],
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'token',
                'user' => ['id', 'email'],
            ],
        ]);

    expect($response->json('data.token'))->toBeString()->not->toBeEmpty();
});

it('returns 422 when code is incorrect or expired', function () {
    Mail::fake();

    $contact = 'reader@example.com';

    $this->postJson('/api/v1/auth/send-code', [
        'contact' => $contact,
    ])->assertOk();

    $this->postJson('/api/v1/auth/verify-code', [
        'contact' => $contact,
        'code' => '0000',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['code']);

    $this->postJson('/api/v1/auth/verify-code', [
        'contact' => 'expired@example.com',
        'code' => '1234',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['code']);
});

it('blocks verification even with valid code after 5 failed attempts', function () {
    Mail::fake();

    $contact = 'brute@example.com';

    $this->postJson('/api/v1/auth/send-code', [
        'contact' => $contact,
    ])->assertOk();

    $cached = Cache::get('auth:' . sha1($contact) . ':code');
    $realCode = (string) $cached['code'];
    $wrongCode = $realCode === '1111' ? '2222' : '1111';

    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/v1/auth/verify-code', [
            'contact' => $contact,
            'code' => $wrongCode,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['code']);
    }

    $this->postJson('/api/v1/auth/verify-code', [
        'contact' => $contact,
        'code' => $realCode,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['code']);
});

it('returns 429 when requesting a new code within one minute', function () {
    Mail::fake();

    $contact = 'cooldown@example.com';

    $this->postJson('/api/v1/auth/send-code', [
        'contact' => $contact,
    ])->assertOk();

    $this->postJson('/api/v1/auth/send-code', [
        'contact' => $contact,
    ])->assertTooManyRequests();
});
