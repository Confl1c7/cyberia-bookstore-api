<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\AuthorResource;
use App\Repositories\Catalog\AuthorRepository;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @tags Каталог
 */
final class AuthorIndexController extends Controller
{
    public function __construct(
        private readonly AuthorRepository $authorRepository,
    ) {
    }

    /**
     * Список авторов
     */
    public function __invoke(): AnonymousResourceCollection
    {
        $authors = $this->authorRepository->paginateWithBooksInfo();

        return AuthorResource::collection($authors);
    }
}
