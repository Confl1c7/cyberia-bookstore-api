<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        User::factory(5)->create();

        $genreNames = [
            'Фантастика',
            'Фэнтези',
            'Детектив',
            'Классическая литература',
            'Научпоп',
            'Психология',
            'Исторический роман',
            'Триллер',
            'Приключения',
            'Бизнес и саморазвитие',
        ];

        $genres = collect($genreNames)->map(function (string $name) {
            return Genre::query()->create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        });

        $authors = Author::factory(20)->create();

        Book::factory(100)
            ->recycle($authors)
            ->create()
            ->each(function (Book $book) use ($genres) {
                $randomGenreIds = $genres->random(rand(1, 3))->pluck('id');
                $book->genres()->attach($randomGenreIds);
            });
    }
}
