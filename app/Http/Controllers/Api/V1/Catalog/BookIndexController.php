<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Catalog\GetBooksRequest;
use App\Http\Resources\Catalog\BookResource;
use App\Repositories\Catalog\BookRepository;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @tags Каталог
 */
final class BookIndexController extends Controller
{
    public function __construct(
        private readonly BookRepository $bookRepository,
    ) {
    }

    /**
     * Список книг
     */
    public function __invoke(GetBooksRequest $request): AnonymousResourceCollection
    {
        $books = $this->bookRepository->paginateCatalog(
            $request->toDto(),
            $request->user('sanctum')?->id,
        );

        return BookResource::collection($books);
    }
}
