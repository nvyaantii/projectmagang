<?php

namespace App\Filament\Resources\Laporans\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LaporanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama')
                    ->label('Nama Pelapor'),

                TextEntry::make('deskripsi')
                    ->label('Deskripsi')
                    ->columnSpanFull(),

                ImageEntry::make('foto')
                    ->label('Foto')
                    ->disk('public'),

                TextEntry::make('status')
                    ->badge(),

                TextEntry::make('latitude'),

                TextEntry::make('longitude'),

                TextEntry::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime(),

                TextEntry::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime(),

                TextEntry::make('user_id')
                    ->label('User ID'),
            ]);
    }
}