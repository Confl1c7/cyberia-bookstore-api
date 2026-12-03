<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\BookResource;
use App\Repositories\Catalog\BookRepository;

/**
 * @tags Каталог
 */
final class BookShowController extends Controller
{
    public function __construct(
        private readonly BookRepository $bookRepository,
    ) {
    }

    /**
     * Карточка книги
     */
    public function __invoke(int $book): BookResource
    {
        $bookModel = $this->bookRepository->getByIdWithRelations($book);

        return BookResource::make($bookModel);
    }
}
