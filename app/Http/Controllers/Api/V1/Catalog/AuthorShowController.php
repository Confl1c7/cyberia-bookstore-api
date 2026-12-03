<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\AuthorResource;
use App\Repositories\Catalog\AuthorRepository;

/**
 * @tags Каталог
 */
final class AuthorShowController extends Controller
{
    public function __construct(
        private readonly AuthorRepository $authorRepository,
    ) {
    }

    /**
     * Карточка автора
     */
    public function __invoke(int $author): AuthorResource
    {
        $authorModel = $this->authorRepository->getByIdWithBooks($author);

        return AuthorResource::make($authorModel);
    }
}
