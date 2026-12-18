<?php

namespace App\Filament\Resources\Genres\Tables;

use App\Models\Genre;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GenresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('books_count')
                    ->label('Книг')
                    ->counts('books')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->before(function (DeleteAction $action, Genre $record): void {
                        if ($record->books()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Невозможно удалить жанр')
                                ->body('К этому жанру привязаны книги. Сначала отвяжите все книги от жанра.')
                                ->send();

                            $action->cancel();
                        }
                    }),
            ]);
    }
}
