<?php

namespace App\Services\Favorites;

use App\Models\Book;
use App\Models\User;

final class FavoriteService
{
    public function add(User $user, Book $book): void
    {
        $user->favoriteBooks()->syncWithoutDetaching([$book->id]);
    }

    public function remove(User $user, Book $book): void
    {
        $user->favoriteBooks()->detach($book->id);
    }

    public function clear(User $user): void
    {
        $user->favoriteBooks()->detach();
    }
}
