<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Laravel\Telescope\Telescope;

class PerformanceSeeder extends Seeder
{
    public function run(): void
    {
        Telescope::stopRecording();
        DB::disableQueryLog();

        $now = now()->toDateTimeString();

        $authorsCount = DB::table('authors')->count();
        if ($authorsCount < 200) {
            $authors = [];
            for ($i = $authorsCount + 1; $i <= 200; $i++) {
                $authors[] = [
                    'last_name' => 'Автор ' . $i,
                    'first_name' => 'Имя ' . $i,
                    'middle_name' => null,
                    'birth_date' => '1980-01-01',
                    'biography' => 'Описание автора ' . $i,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('authors')->insert($authors);
        }

        if (DB::table('genres')->count() === 0) {
            $genres = [];
            for ($i = 1; $i <= 10; $i++) {
                $genres[] = [
                    'name' => 'Жанр ' . $i,
                    'slug' => 'genre-' . $i,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('genres')->insert($genres);
        }

        $usersCount = DB::table('users')->count();
        if ($usersCount < 500) {
            $users = [];
            for ($i = $usersCount + 1; $i <= 500; $i++) {
                $users[] = [
                    'first_name' => 'Пользователь ' . $i,
                    'last_name' => 'Тест',
                    'email' => 'user' . $i . '@example.com',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('users')->insert($users);
        }

        $authorIds = DB::table('authors')->pluck('id')->all();
        $genreIds = DB::table('genres')->pluck('id')->all();
        $userIds = DB::table('users')->pluck('id')->all();

        $totalAuthors = count($authorIds);
        $totalGenres = count($genreIds);
        $totalUsers = count($userIds);

        $books = [];
        $bookGenres = [];
        $startBookId = (int) (DB::table('books')->max('id') ?? 0) + 1;

        for ($i = 0; $i < 100000; $i++) {
            $bookId = $startBookId + $i;
            $price = random_int(25000, 350000);

            $books[] = [
                'id' => $bookId,
                'author_id' => $authorIds[$i % $totalAuthors],
                'title' => 'Книга ' . $bookId,
                'description' => 'Описание книги ' . $bookId,
                'published_year' => random_int(1950, 2026),
                'price' => $price,
                'old_price' => $i % 4 === 0 ? $price + 15000 : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $bookGenres[] = [
                'book_id' => $bookId,
                'genre_id' => $genreIds[$i % $totalGenres],
            ];

            if (count($books) === 2000) {
                DB::table('books')->insert($books);
                DB::table('book_genre')->insert($bookGenres);
                $books = [];
                $bookGenres = [];
            }
        }

        if ($books !== []) {
            DB::table('books')->insert($books);
            DB::table('book_genre')->insert($bookGenres);
        }

        $reviews = [];
        for ($i = 0; $i < 100000; $i++) {
            $bookId = $startBookId + $i;

            for ($j = 0; $j < 3; $j++) {
                $userId = $userIds[($i + $j) % $totalUsers];

                $reviews[] = [
                    'user_id' => $userId,
                    'book_id' => $bookId,
                    'rating' => random_int(1, 5),
                    'text' => 'Текст отзыва на книгу ' . $bookId,
                    'pros' => 'Хорошая книга',
                    'cons' => null,
                    'is_anonymous' => $j === 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($reviews) === 3000) {
                    DB::table('reviews')->insert($reviews);
                    $reviews = [];
                }
            }
        }

        if ($reviews !== []) {
            DB::table('reviews')->insert($reviews);
        }

        Telescope::startRecording();
    }
}
