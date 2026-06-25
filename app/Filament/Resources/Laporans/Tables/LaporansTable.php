<?php

namespace App\Filament\Resources\Laporans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Table;

class LaporansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->searchable(),

                // Menggunakan TextColumn + HTML untuk membongkar Array JSON Foto
                TextColumn::make('foto')
                    ->label('Foto')
                    ->html()
                    ->formatStateUsing(function ($state) {
                        if (! $state) {
                            return '-';
                        }

                        // Decode string JSON dari database menjadi array PHP
                        $fotos = json_decode($state, true);

                        if (! is_array($fotos) || count($fotos) === 0) {
                            return '-';
                        }

                        // Render semua foto ke dalam bentuk elemen HTML img berjejer
                        $htmlOutput = '<div style="display: flex; gap: 5px;">';
                        foreach ($fotos as $foto) {
                            $url = asset('storage/' . $foto);
                            $htmlOutput .= '<img src="' . $url . '" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 1px solid #ddd;" alt="Foto">';
                        }
                        $htmlOutput .= '</div>';

                        return $htmlOutput;
                    }),

                // STATUS BISA DIUBAH LANGSUNG (DENGAN OPSI DIHENTIKAN)
                SelectColumn::make('status')
                    ->options([
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                        'dihentikan' => 'Dihentikan', // ✨ Opsi baru ditambahkan di sini
                    ])
                    ->selectablePlaceholder(false),

                TextColumn::make('latitude')
                    ->label('Lat'),

                TextColumn::make('longitude')
                    ->label('Long'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}