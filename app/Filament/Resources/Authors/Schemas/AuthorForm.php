<?php

namespace App\Filament\Resources\Authors\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AuthorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('ФИО')
                    ->required()
                    ->maxLength(255),

                DatePicker::make('birth_date')
                    ->label('Дата рождения')
                    ->maxDate(now()),

                Textarea::make('bio')
                    ->label('Биография')
                    ->rows(4)
                    ->columnSpanFull(),

                SpatieMediaLibraryFileUpload::make('avatar')
                    ->label('Аватар')
                    ->collection('avatar')
                    ->image()
                    ->avatar()
                    ->imageEditor(),
            ]);
    }
}
