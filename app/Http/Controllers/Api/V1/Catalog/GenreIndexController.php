<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\GenreResource;
use App\Repositories\Catalog\GenreRepository;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @tags Каталог
 */
final class GenreIndexController extends Controller
{
    public function __construct(
        private readonly GenreRepository $genreRepository,
    ) {
    }

    /**
     * Список жанров
     */
    public function __invoke(): AnonymousResourceCollection
    {
        $genres = $this->genreRepository->getAllWithBooksCount();

        return GenreResource::collection($genres);
    }
}
