<?php

namespace App\Filament\Resources\Lokets\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LoketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nomor')->label('Nomor Loket')->numeric(),
                TextEntry::make('nama')->label('Nama Loket'),
                TextEntry::make('layanan.nama')->label('Layanan'),
                IconEntry::make('aktif')
                    ->label('Status Aktif')
                    ->boolean()
                    ->trueIcon('heroicon-s-check-circle')
                    ->falseIcon('heroicon-s-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime()->placeholder('-'),
                TextEntry::make('updated_at')->label('Diperbarui')->dateTime()->placeholder('-'),
            ]);
    }
}
