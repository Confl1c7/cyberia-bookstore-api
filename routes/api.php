<?php

use App\Http\Controllers\Api\V1\Auth\LogoutController;
use App\Http\Controllers\Api\V1\Auth\SendVerificationCodeController;
use App\Http\Controllers\Api\V1\Auth\SocialCallbackController;
use App\Http\Controllers\Api\V1\Auth\SocialRedirectController;
use App\Http\Controllers\Api\V1\Auth\VerifyCodeController;
use App\Http\Controllers\Api\V1\Catalog\AuthorIndexController;
use App\Http\Controllers\Api\V1\Catalog\AuthorShowController;
use App\Http\Controllers\Api\V1\Catalog\BookIndexController;
use App\Http\Controllers\Api\V1\Catalog\BookShowController;
use App\Http\Controllers\Api\V1\Catalog\GenreIndexController;
use App\Http\Controllers\Api\V1\Favorites\FavoriteClearController;
use App\Http\Controllers\Api\V1\Favorites\FavoriteDestroyController;
use App\Http\Controllers\Api\V1\Favorites\FavoriteIndexController;
use App\Http\Controllers\Api\V1\Favorites\FavoriteStoreController;
use App\Http\Controllers\Api\V1\Profile\SendContactChangeCodeController;
use App\Http\Controllers\Api\V1\Profile\ShowProfileController;
use App\Http\Controllers\Api\V1\Profile\UpdateProfileController;
use App\Http\Controllers\Api\V1\Profile\VerifyContactChangeController;
use App\Http\Controllers\Api\V1\Reviews\ReviewIndexController;
use App\Http\Controllers\Api\V1\Reviews\ReviewStoreController;
use App\Http\Controllers\Api\V1\Reviews\ReviewVoteController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('v1.')
    ->group(function () {
        Route::prefix('auth')
            ->name('auth.')
            ->group(function () {
                Route::post('send-code', SendVerificationCodeController::class)->name('send-code');
                Route::post('verify-code', VerifyCodeController::class)->name('verify-code');
                Route::get('{provider}/redirect', SocialRedirectController::class)->name('social.redirect');
                Route::post('{provider}/callback', SocialCallbackController::class)->name('social.callback');

                Route::middleware('auth:sanctum')->group(function () {
                    Route::post('logout', LogoutController::class)->name('logout');
                });
            });

        Route::middleware('auth:sanctum')
            ->prefix('profile')
            ->name('profile.')
            ->group(function () {
                Route::get('/', ShowProfileController::class)->name('show');
                Route::put('/', UpdateProfileController::class)->name('update');
                Route::post('contact/send-code', SendContactChangeCodeController::class)->name('contact.send-code');
                Route::post('contact/verify', VerifyContactChangeController::class)->name('contact.verify');
            });

        Route::middleware('auth:sanctum')
            ->prefix('favorites')
            ->name('favorites.')
            ->group(function () {
                Route::get('/', FavoriteIndexController::class)->name('index');
                Route::delete('/', FavoriteClearController::class)->name('clear');
                Route::post('{book}', FavoriteStoreController::class)->whereNumber('book')->name('store');
                Route::delete('{book}', FavoriteDestroyController::class)->whereNumber('book')->name('destroy');
            });

        Route::get('genres', GenreIndexController::class)->name('genres.index');

        Route::prefix('authors')
            ->name('authors.')
            ->group(function () {
                Route::get('/', AuthorIndexController::class)->name('index');
                Route::get('{author}', AuthorShowController::class)->whereNumber('author')->name('show');
            });

        Route::prefix('books')
            ->name('books.')
            ->group(function () {
                Route::get('/', BookIndexController::class)->name('index');
                Route::get('{book}', BookShowController::class)->whereNumber('book')->name('show');
                Route::get('{book}/reviews', ReviewIndexController::class)->whereNumber('book')->name('reviews.index');

                Route::middleware('auth:sanctum')->group(function () {
                    Route::post('{book}/reviews', ReviewStoreController::class)->whereNumber('book')->name('reviews.store');
                });
            });

        Route::middleware('auth:sanctum')
            ->prefix('reviews')
            ->name('reviews.')
            ->group(function () {
                Route::post('{review}/vote', ReviewVoteController::class)->whereNumber('review')->name('vote');
            });
    });
