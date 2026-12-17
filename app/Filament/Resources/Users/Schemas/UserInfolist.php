<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),

                TextEntry::make('first_name')
                    ->label('Имя')
                    ->placeholder('Не указано'),

                TextEntry::make('last_name')
                    ->label('Фамилия')
                    ->placeholder('Не указана'),

                TextEntry::make('email')
                    ->label('Email')
                    ->placeholder('Не указан'),

                TextEntry::make('phone')
                    ->label('Телефон')
                    ->placeholder('Не указан'),

                TextEntry::make('created_at')
                    ->label('Дата регистрации')
                    ->dateTime('d.m.Y H:i'),

                TextEntry::make('updated_at')
                    ->label('Дата обновления')
                    ->dateTime('d.m.Y H:i'),
            ]);
    }
}
