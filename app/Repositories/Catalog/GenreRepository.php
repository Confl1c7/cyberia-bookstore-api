<?php

namespace App\Repositories\Catalog;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Collection;

final readonly class GenreRepository
{
    /**
     * @return Collection<int, Genre>
     */
    public function getAllWithBooksCount(): Collection
    {
        return Genre::query()
            ->withCount('books')
            ->orderBy('name')
            ->get();
    }
}
