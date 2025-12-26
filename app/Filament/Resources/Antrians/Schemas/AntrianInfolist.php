<?php

namespace App\Filament\Resources\Antrians\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AntrianInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nomor_antrian'),
                TextEntry::make('layanan.id')
                    ->label('Layanan'),
                TextEntry::make('loket.id')
                    ->label('Loket')
                    ->placeholder('-'),
                TextEntry::make('dilayani_oleh')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('waktu_dipanggil')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('waktu_selesai')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
