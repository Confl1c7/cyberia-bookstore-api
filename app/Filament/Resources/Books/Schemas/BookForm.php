<?php

namespace App\Filament\Resources\Books\Schemas;

use App\Enums\MediaCollectionType;
use App\Models\Author;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),

                Select::make('author_id')
                    ->label('Автор')
                    ->relationship('author', 'last_name')
                    ->getOptionLabelFromRecordUsing(fn(Author $record): string => $record->full_name)
                    ->searchable(['last_name', 'first_name', 'middle_name'])
                    ->preload()
                    ->required(),

                Select::make('genres')
                    ->label('Жанры')
                    ->relationship('genres', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('published_year')
                    ->label('Год издания')
                    ->numeric()
                    ->minValue(1000)
                    ->maxValue((int) date('Y') + 1)
                    ->required(),

                TextInput::make('price')
                    ->label('Цена (₽)')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01)
                    ->required(),

                TextInput::make('old_price')
                    ->label('Старая цена (₽)')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01),

                Textarea::make('description')
                    ->label('Описание')
                    ->rows(4)
                    ->columnSpanFull(),

                SpatieMediaLibraryFileUpload::make('covers')
                    ->label('Обложки')
                    ->collection(MediaCollectionType::Covers->value)
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->columnSpanFull(),
            ]);
    }
}
