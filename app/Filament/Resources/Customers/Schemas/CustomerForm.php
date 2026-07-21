<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nik')
                ->label('NIK')
                ->required()
                ->length(16)
                ->unique(ignoreRecord: true),

                TextInput::make('nama')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('password')
                    ->password()
                    ->required()
                    ->minLength(6)
                    ->maxLength(255),

                TextInput::make('no_hp')
                    ->label('No HP')
                    ->tel()
                    ->required(),

                Textarea::make('alamat')
                    ->required()
                    ->rows(3),
            ]);
    }
}
