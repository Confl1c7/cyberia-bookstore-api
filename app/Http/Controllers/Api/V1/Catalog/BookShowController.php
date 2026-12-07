<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\BookResource;
use App\Repositories\Catalog\BookRepository;
use Illuminate\Http\Request;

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
    public function __invoke(Request $request, int $book): BookResource
    {
        $bookModel = $this->bookRepository->getByIdWithRelations(
            $book,
            $request->user('sanctum')?->id,
        );

        return BookResource::make($bookModel);
    }
}
