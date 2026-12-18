<?php

namespace App\Filament\Resources\Genres\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class GenreInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),

                TextEntry::make('name')
                    ->label('Название'),

                TextEntry::make('slug')
                    ->label('Slug'),

                TextEntry::make('created_at')
                    ->label('Дата создания')
                    ->dateTime('d.m.Y H:i'),

                TextEntry::make('updated_at')
                    ->label('Дата обновления')
                    ->dateTime('d.m.Y H:i'),
            ]);
    }
}
