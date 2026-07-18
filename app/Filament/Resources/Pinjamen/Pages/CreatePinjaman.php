<?php

namespace App\Filament\Resources\Pinjamen\Pages;

use App\Filament\Resources\Pinjamen\PinjamanResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Kendaraan;

class CreatePinjaman extends CreateRecord
{
    protected static string $resource = PinjamanResource::class;

    protected function afterCreate(): void
    {
        Kendaraan::find($this->record->kendaraan_id)
            ?->update([
                'status' => 'dipinjam',
            ]);
    }
}
