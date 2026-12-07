<?php

namespace App\Http\Controllers\Api\V1\Favorites;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\BookResource;
use App\Models\User;
use App\Repositories\Catalog\BookRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @tags Избранное
 */
final class FavoriteIndexController extends Controller
{
    public function __construct(
        private readonly BookRepository $bookRepository,
    ) {
    }

    /**
     * Список избранных книг
     */
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = $request->user();

        $books = $this->bookRepository->paginateUserFavorites($user);

        return BookResource::collection($books);
    }
}
