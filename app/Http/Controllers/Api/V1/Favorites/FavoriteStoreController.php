<?php

namespace App\Http\Controllers\Api\V1\Favorites;

use App\Http\Controllers\Controller;
use App\Http\Resources\Common\MessageResource;
use App\Models\Book;
use App\Models\User;
use App\Services\Favorites\FavoriteService;
use Illuminate\Http\Request;

/**
 * @tags Избранное
 */
final class FavoriteStoreController extends Controller
{
    public function __construct(
        private readonly FavoriteService $favoriteService,
    ) {
    }

    /**
     * Добавить книгу в избранное
     */
    public function __invoke(Request $request, Book $book): MessageResource
    {
        /** @var User $user */
        $user = $request->user();

        $this->favoriteService->add($user, $book);

        return MessageResource::make('Книга добавлена в избранное.');
    }
}
