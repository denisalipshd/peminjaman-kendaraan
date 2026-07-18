<?php

namespace App\Filament\Resources\Pinjamen\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;

class PinjamanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('customer_id')
                    ->relationship('customer', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('kendaraan_id')
                    ->relationship('kendaraan', 'nama_kendaraan')
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('tanggal_pinjam')
                    ->required(),

                DatePicker::make('tanggal_kembali')
                    ->required(),

                Select::make('status')
                    ->options([
                        'dipinjam' => 'Dipinjam',
                        'selesai' => 'Selesai',
                    ])
                    ->required(),
            ]);
    }
}
