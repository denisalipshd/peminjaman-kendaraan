<?php

namespace App\Filament\Resources\Pinjamen\Pages;

use App\Filament\Resources\Pinjamen\PinjamanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Models\Kendaraan;

class EditPinjaman extends EditRecord
{
    protected static string $resource = PinjamanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $kendaraan = Kendaraan::find($this->record->kendaraan_id);

        if (! $kendaraan) {
            return;
        }

        $kendaraan->update([
            'status' => $this->record->status === 'selesai'
                ? 'tersedia'
                : 'dipinjam',
        ]);
    }
}
