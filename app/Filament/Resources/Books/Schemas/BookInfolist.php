<?php

namespace App\Filament\Resources\Books\Schemas;

use App\Enums\MediaCollectionType;
use App\Models\Book;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BookInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                SpatieMediaLibraryImageEntry::make('covers')
                    ->label('Обложки')
                    ->collection(MediaCollectionType::Covers->value)
                    ->columnSpanFull(),

                TextEntry::make('title')
                    ->label('Название'),

                TextEntry::make('author.full_name')
                    ->label('Автор'),

                TextEntry::make('genres.name')
                    ->label('Жанры')
                    ->badge(),

                TextEntry::make('published_year')
                    ->label('Год издания'),

                TextEntry::make('price')
                    ->label('Цена')
                    ->money('RUB'),

                TextEntry::make('old_price')
                    ->label('Старая цена')
                    ->money('RUB')
                    ->placeholder('Нет скидки'),

                TextEntry::make('average_rating')
                    ->label('Средний рейтинг')
                    ->state(function (Book $record): string {
                        $avg = $record->reviews()->avg('rating');

                        return is_numeric($avg) ? number_format((float) $avg, 2) . ' / 5' : 'Нет оценок';
                    }),

                TextEntry::make('description')
                    ->label('Описание')
                    ->placeholder('Описание отсутствует')
                    ->columnSpanFull(),
            ]);
    }
}
