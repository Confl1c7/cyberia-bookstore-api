<?php

use App\Enums\AuditEvent;
use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\Author;
use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;

it('logs book creation, update with old and new values, and deletion by admin with ip', function () {
    $admin = Admin::query()->create([
        'name' => 'Админ',
        'email' => 'admin-audit@bookstore.local',
        'password' => 'password',
    ]);

    $this->actingAs($admin, 'admin');

    $author = Author::factory()->create();

    $book = Book::query()->create([
        'author_id' => $author->id,
        'title' => 'Исходное название',
        'description' => 'Описание',
        'published_year' => 2024,
        'price' => 500.00,
    ]);

    $createdLog = AuditLog::query()
        ->where('auditable_type', Book::class)
        ->where('auditable_id', $book->id)
        ->where('event', AuditEvent::Created->value)
        ->first();

    expect($createdLog)->not->toBeNull()
        ->and($createdLog->actor_type)->toBe(Admin::class)
        ->and($createdLog->actor_id)->toBe($admin->id)
        ->and($createdLog->ip_address)->not->toBeNull()
        ->and($createdLog->old_values)->toBeNull()
        ->and($createdLog->new_values['title'])->toBe('Исходное название');

    $book->update([
        'title' => 'Новое название',
        'price' => 750.00,
    ]);

    $updatedLog = AuditLog::query()
        ->where('auditable_type', Book::class)
        ->where('auditable_id', $book->id)
        ->where('event', AuditEvent::Updated->value)
        ->first();

    expect($updatedLog)->not->toBeNull()
        ->and($updatedLog->actor_id)->toBe($admin->id)
        ->and($updatedLog->old_values['title'])->toBe('Исходное название')
        ->and($updatedLog->new_values['title'])->toBe('Новое название')
        ->and((float) $updatedLog->old_values['price'])->toBe(500.0)
        ->and($updatedLog->new_values['price'])->toBe(75000);

    $bookId = $book->id;
    $book->delete();

    $deletedLog = AuditLog::query()
        ->where('auditable_type', Book::class)
        ->where('auditable_id', $bookId)
        ->where('event', AuditEvent::Deleted->value)
        ->first();

    expect($deletedLog)->not->toBeNull()
        ->and($deletedLog->old_values['title'])->toBe('Новое название')
        ->and($deletedLog->new_values)->toBeNull();
});

it('logs review creation and user profile update with actor', function () {
    $user = User::factory()->create([
        'first_name' => 'Иван',
    ]);
    $book = Book::factory()->create();

    Sanctum::actingAs($user);

    $this->postJson("/api/v1/books/{$book->id}/reviews", [
        'rating' => 5,
        'text' => 'Отличная книга, рекомендую всем читателям!',
    ])->assertCreated();

    $reviewLog = AuditLog::query()
        ->where('auditable_type', Review::class)
        ->where('event', AuditEvent::Created->value)
        ->first();

    expect($reviewLog)->not->toBeNull()
        ->and($reviewLog->actor_type)->toBe(User::class)
        ->and($reviewLog->actor_id)->toBe($user->id);

    $this->putJson('/api/v1/profile', [
        'first_name' => 'Пётр',
    ])->assertOk();

    $profileLog = AuditLog::query()
        ->where('auditable_type', User::class)
        ->where('auditable_id', $user->id)
        ->where('event', AuditEvent::Updated->value)
        ->first();

    expect($profileLog)->not->toBeNull()
        ->and($profileLog->old_values['first_name'])->toBe('Иван')
        ->and($profileLog->new_values['first_name'])->toBe('Пётр');
});

it('logs actions without actor when performed without authenticated user', function () {
    $author = Author::factory()->create();

    $book = Book::query()->create([
        'author_id' => $author->id,
        'title' => 'Системная книга',
        'published_year' => 2025,
        'price' => 300.00,
    ]);

    $log = AuditLog::query()
        ->where('auditable_type', Book::class)
        ->where('auditable_id', $book->id)
        ->where('event', AuditEvent::Created->value)
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->actor_type)->toBeNull()
        ->and($log->actor_id)->toBeNull();
});

it('logs successful customer logins', function () {
    Mail::fake();

    $contact = 'login-audit@example.com';

    $this->postJson('/api/v1/auth/send-code', [
        'contact' => $contact,
    ])->assertOk();

    $cached = Cache::get('auth:' . sha1($contact) . ':code');

    $this->postJson('/api/v1/auth/verify-code', [
        'contact' => $contact,
        'code' => (string) $cached['code'],
    ])->assertOk();

    $loginLog = AuditLog::query()
        ->where('event', AuditEvent::Login->value)
        ->first();

    expect($loginLog)->not->toBeNull()
        ->and($loginLog->actor_type)->toBe(User::class)
        ->and($loginLog->new_values['contact'])->toBe($contact);
});

it('does not cancel primary action when audit logging fails', function () {
    AuditLog::creating(function (): void {
        throw new RuntimeException('Simulated audit database failure');
    });

    $author = Author::factory()->create();

    $book = Book::query()->create([
        'author_id' => $author->id,
        'title' => 'Книга при сбое журнала',
        'published_year' => 2025,
        'price' => 450.00,
    ]);

    expect($book->exists)->toBeTrue();
    $this->assertDatabaseHas('books', ['id' => $book->id]);
});
