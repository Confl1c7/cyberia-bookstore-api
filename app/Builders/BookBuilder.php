<?php

namespace App\Builders;

use App\DTOs\Api\V1\Catalog\BookFilterDTO;
use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends Builder<Book>
 */
final class BookBuilder extends Builder
{
    public function applyFilters(BookFilterDTO $filters): self
    {
        return $this
            ->filterByAuthor($filters->authorId)
            ->filterByGenre($filters->genreId)
            ->filterByYearFrom($filters->yearFrom)
            ->filterByYearTo($filters->yearTo)
            ->filterByPriceFrom($filters->priceFrom)
            ->filterByPriceTo($filters->priceTo);
    }

    public function filterByAuthor(?int $authorId): self
    {
        return $this->when(
            $authorId !== null,
            fn(self $query) => $query->where('author_id', $authorId),
        );
    }

    public function filterByGenre(?int $genreId): self
    {
        return $this->when(
            $genreId !== null,
            fn(self $query) => $query->whereHas('genres', fn(Builder $q) => $q->whereKey($genreId)),
        );
    }

    public function filterByYearFrom(?int $yearFrom): self
    {
        return $this->when(
            $yearFrom !== null,
            fn(self $query) => $query->where('published_year', '>=', $yearFrom),
        );
    }

    public function filterByYearTo(?int $yearTo): self
    {
        return $this->when(
            $yearTo !== null,
            fn(self $query) => $query->where('published_year', '<=', $yearTo),
        );
    }

    public function filterByPriceFrom(?float $priceFrom): self
    {
        return $this->when(
            $priceFrom !== null,
            fn(self $query) => $query->where('price', '>=', $priceFrom),
        );
    }

    public function filterByPriceTo(?float $priceTo): self
    {
        return $this->when(
            $priceTo !== null,
            fn(self $query) => $query->where('price', '<=', $priceTo),
        );
    }

    public function applySort(?string $sort): self
    {
        if ($sort === null || $sort === '') {
            return $this->orderByDesc('created_at')->orderByDesc('id');
        }

        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $field = ltrim($sort, '-');

        $column = match ($field) {
            'created_at' => 'created_at',
            'price' => 'price',
            'year' => 'published_year',
            default => 'created_at',
        };

        return $this->orderBy($column, $direction)->orderByDesc('id');
    }

    public function withFavoriteFlag(?int $userId): self
    {
        return $this->when(
            $userId !== null,
            fn(self $query) => $query->withExists([
                'favoritedBy as is_favorite' => fn(Builder $q) => $q->where('user_id', $userId),
            ]),
        );
    }

    public function withRatingStats(): self
    {
        return $this
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');
    }
}
