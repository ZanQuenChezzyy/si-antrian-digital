<?php

namespace App\Filament\Resources\Lokets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class LoketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2) // 2 kolom untuk rapi
                    ->schema([
                        TextInput::make('nomor')
                            ->label('Nomor Loket')
                            ->numeric()
                            ->placeholder('Contoh: 1')
                            ->required()
                            ->columnSpan(1)
                            ->helperText('Nomor unik loket'),

                        TextInput::make('nama')
                            ->label('Nama Loket')
                            ->placeholder('Contoh: Loket A')
                            ->required()
                            ->columnSpan(1)
                            ->helperText('Nama loket yang tampil di display'),

                        Select::make('layanan_id')
                            ->label('Layanan')
                            ->relationship('layanan', 'nama')
                            ->searchable()
                            ->required()
                            ->preload()
                            ->columnSpan(2)
                            ->helperText('Pilih layanan yang akan ditangani loket ini'),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->columnSpan(2)
                            ->helperText('Apakah loket ini aktif?'),
                    ])->columnSpanFull(),
            ]);
    }
}
