<?php

namespace App\Filament\Resources\Laporans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry; // 🔥 INI PENTING
use Filament\Schemas\Schema;

class LaporanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextEntry::make('nama'),
                TextEntry::make('deskripsi'),

                // 🔥 INI YANG DIPERBAIKI
                ImageEntry::make('foto')
                    ->disk('public')
                    ->label('Foto'),

                TextEntry::make('status'),

                TextEntry::make('latitude'),
                TextEntry::make('longitude'),

                TextEntry::make('created_at')
                    ->dateTime(),

                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}