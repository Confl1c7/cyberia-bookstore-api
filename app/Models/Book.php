<?php

namespace App\Models;

use App\Builders\BookBuilder;
use App\Casts\MoneyCast;
use App\Enums\MediaCollectionType;
use App\Observers\AuditableObserver;
use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UseEloquentBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @method static BookBuilder query()
 */
#[ObservedBy(AuditableObserver::class)]
#[UseEloquentBuilder(BookBuilder::class)]

class Book extends Model implements HasMedia
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

    use InteractsWithMedia;

    protected $guarded = ['id'];

    protected $casts = [
        'published_year' => 'integer',
        'price' => MoneyCast::class,
        'old_price' => MoneyCast::class,
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class, 'author_id', 'id');
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'book_genre', 'book_id', 'genre_id');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites', 'book_id', 'user_id')
            ->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'book_id', 'id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(MediaCollectionType::Covers->value)
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }
}
