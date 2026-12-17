<?php

namespace App\Http\Resources\Catalog;

use App\Enums\MediaCollectionType;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\MissingValue;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @mixin Book
 */
final class BookResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     title: string,
     *     description: ?string,
     *     published_year: int,
     *     price: float,
     *     old_price: ?float,
     *     rating_avg: ?float,
     *     reviews_count: int,
     *     is_favorite: bool,
     *     covers: list<array{id: int, url: string}>,
     *     author: AuthorResource,
     *     genres: AnonymousResourceCollection|MissingValue
     * }
     */
    public function toArray(Request $request): array
    {
        $ratingAvg = $this->resource->getAttribute('reviews_avg_rating');
        $reviewsCount = $this->resource->getAttribute('reviews_count');

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'published_year' => $this->published_year,
            'price' => $this->price,
            'old_price' => $this->old_price,
            'rating_avg' => is_numeric($ratingAvg) ? round((float) $ratingAvg, 2) : null,
            'reviews_count' => is_numeric($reviewsCount) ? (int) $reviewsCount : 0,
            'is_favorite' => (bool) $this->resource->getAttribute('is_favorite'),
            'covers' => $this->getMedia(MediaCollectionType::Covers->value)->map(fn(Media $media) => [
                'id' => $media->id,
                'url' => $media->getFullUrl(),
            ])->values()->all(),
            'author' => AuthorResource::make($this->whenLoaded('author')),
            'genres' => GenreResource::collection($this->whenLoaded('genres')),
        ];
    }
}
