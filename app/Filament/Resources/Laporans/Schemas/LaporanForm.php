<?php

namespace App\Filament\Resources\Laporans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LaporanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('foto')
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required()
                    ->default('proses'),
                TextInput::make('latitude'),
                TextInput::make('longitude'),
                TextInput::make('user_id')
                    ->numeric(),
            ]);
    }
}
