<?php

namespace App\Http\Resources\Catalog;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\MissingValue;

/**
 * @mixin Genre
 */
final class GenreResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     slug: string,
     *     books_count: int|MissingValue
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'books_count' => $this->whenCounted('books'),
        ];
    }
}
