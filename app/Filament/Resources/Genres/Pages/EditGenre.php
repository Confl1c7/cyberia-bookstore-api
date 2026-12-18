<?php

namespace App\Filament\Resources\Genres\Pages;

use App\Filament\Resources\Genres\GenreResource;
use App\Models\Genre;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditGenre extends EditRecord
{
    protected static string $resource = GenreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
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
        ];
    }
}
