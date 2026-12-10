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
final class FavoriteDestroyController extends Controller
{
    public function __construct(
        private readonly FavoriteService $favoriteService,
    ) {
    }

    /**
     * Удалить книгу из избранного
     */
    public function __invoke(Request $request, Book $book): MessageResource
    {
        /** @var User $user */
        $user = $request->user();

        $this->favoriteService->remove($user, $book);

        return MessageResource::make(__('messages.favorites.removed'));
    }
}
