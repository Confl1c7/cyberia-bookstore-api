<?php

namespace App\Filament\Resources\Books\RelationManagers;

use App\Models\Review;
use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';

    protected static ?string $title = 'Отзывы на книгу';

    protected static ?string $modelLabel = 'отзыв';

    protected static ?string $pluralModelLabel = 'отзывы';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('text')
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('user.email')
                    ->label('Покупатель')
                    ->state(fn(Review $record): string => $record->user->email ?? $record->user->phone ?? 'Пользователь #' . $record->user_id)
                    ->searchable(),

                TextColumn::make('rating')
                    ->label('Оценка')
                    ->badge()
                    ->sortable(),

                TextColumn::make('text')
                    ->label('Текст отзыва')
                    ->wrap()
                    ->searchable(),

                TextColumn::make('pros')
                    ->label('Достоинства')
                    ->wrap()
                    ->toggleable(),

                TextColumn::make('cons')
                    ->label('Недостатки')
                    ->wrap()
                    ->toggleable(),

                IconColumn::make('is_anonymous')
                    ->label('Анонимный')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                DeleteAction::make(),
            ]);
    }
}
