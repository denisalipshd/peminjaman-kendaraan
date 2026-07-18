<?php

namespace App\Filament\Resources\Kendaraans\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KendaraanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_kendaraan')
                ->required(),

                TextInput::make('merk')
                    ->required(),

                TextInput::make('tahun')
                    ->numeric()
                    ->required(),

                Select::make('status')
                    ->options([
                        'tersedia' => 'Tersedia',
                        'dipinjam' => 'Dipinjam',
                    ])
                    ->required(),

                FileUpload::make('gambar')
                    ->image()
                    ->disk('public')
                    ->directory('kendaraan'),
            ]);
    }
}
