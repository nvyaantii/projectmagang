<?php

namespace App\Filament\Resources\Laporans\Pages;

use App\Filament\Resources\Laporans\LaporanResource;
use Filament\Resources\Pages\ListRecords;

class ListLaporans extends ListRecords
{
    protected static string $resource = LaporanResource::class;

    /**
     * Mengosongkan action panel atas untuk menghilangkan tombol "New Laporan"
     */
    protected function getHeaderActions(): array
    {
        return [
            // Dikosongkan agar tombol "New Laporan" merah hilang total
        ];
    }
}