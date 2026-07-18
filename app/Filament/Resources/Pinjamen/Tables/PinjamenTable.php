<?php

namespace App\Filament\Resources\Pinjamen\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Table;

class PinjamenTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.nama')
                    ->label('Customer')
                    ->searchable(),

                TextColumn::make('kendaraan.nama_kendaraan')
                    ->label('Kendaraan')
                    ->searchable(),

                TextColumn::make('tanggal_pinjam')
                    ->date(),

                TextColumn::make('tanggal_kembali')
                    ->date(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'dipinjam' => 'warning',
                        'selesai' => 'success',
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('pdf')
                    ->label('Cetak')
                    ->icon('heroicon-o-printer')
                    ->color('danger')
                    ->url(fn ($record) => route('pinjaman.pdf', $record))
                    ->openUrlInNewTab(),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
