<?php

namespace App\Filament\Resources\Books\Tables;

use App\Enums\MediaCollectionType;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('covers')
                    ->label('Обложка')
                    ->collection(MediaCollectionType::Covers->value)
                    ->limit(1),

                TextColumn::make('title')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('author.full_name')
                    ->label('Автор')
                    ->searchable(['last_name', 'first_name', 'middle_name'])
                    ->sortable(['last_name']),

                TextColumn::make('genres.name')
                    ->label('Жанры')
                    ->badge(),

                TextColumn::make('published_year')
                    ->label('Год')
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Цена')
                    ->money('RUB')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('author_id')
                    ->label('Автор')
                    ->relationship('author', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('genres')
                    ->label('Жанр')
                    ->relationship('genres', 'name')
                    ->searchable()
                    ->preload(),

                Filter::make('price')
                    ->label('Диапазон цен')
                    ->schema([
                        TextInput::make('price_from')
                            ->label('Цена от (₽)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('price_to')
                            ->label('Цена до (₽)')
                            ->numeric()
                            ->minValue(0),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                filled($data['price_from'] ?? null),
                                fn(Builder $query): Builder => $query->where('price', '>=', (int) round((float) $data['price_from'] * 100)),
                            )
                            ->when(
                                filled($data['price_to'] ?? null),
                                fn(Builder $query): Builder => $query->where('price', '<=', (int) round((float) $data['price_to'] * 100)),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
