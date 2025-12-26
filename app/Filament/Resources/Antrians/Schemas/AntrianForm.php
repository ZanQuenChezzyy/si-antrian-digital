<?php

namespace App\Filament\Resources\Antrians\Schemas;

use App\Enums\StatusAntrian;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class AntrianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Antrian Kiri')
                    ->description('Informasi utama antrian')
                    ->columns(1)
                    ->schema([
                        TextInput::make('nomor_antrian')
                            ->label('Nomor Antrian')
                            ->placeholder('Contoh: A001')
                            ->required()
                            ->helperText('Nomor antrian otomatis jika dikosongkan'),

                        Select::make('layanan_id')
                            ->label('Layanan')
                            ->relationship('layanan', 'nama')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->helperText('Pilih layanan yang sesuai'),

                        Select::make('loket_id')
                            ->label('Loket / Counter')
                            ->relationship('loket', 'nama')
                            ->searchable()
                            ->preload()
                            ->helperText('Loket akan otomatis jika tersedia'),
                    ]),

                Section::make('Antrian Kanan')
                    ->description('Status & waktu layanan antrian')
                    ->columns(1)
                    ->schema([
                        Select::make('status')
                            ->label('Status Antrian')
                            ->options([
                                'Menunggu' => 'Menunggu',
                                'Dipanggil' => 'Dipanggil',
                                'Dilayani' => 'Dilayani',
                                'Selesai' => 'Selesai',
                                'Dilewati' => 'Dilewati',
                            ])
                            ->default('Menunggu')
                            ->native()
                            ->preload()
                            ->searchable()
                            ->helperText('Status antrian akan men-trigger tampilan display')
                            ->live()
                            ->afterStateUpdated(function ($set, $state, $get) {
                                if ($state === 'Dipanggil') {
                                    $set('waktu_dipanggil', now());
                                    if (!$get('dilayani_oleh')) {
                                        $set('dilayani_oleh', Auth::id());
                                    }
                                }

                                if (in_array($state, ['Dilayani', 'Selesai'])) {
                                    $set('waktu_selesai', now());
                                }
                            }),

                        Select::make('dilayani_oleh')
                            ->label('Petugas')
                            ->relationship('petugas', 'name')
                            ->native()
                            ->preload()
                            ->searchable()
                            ->helperText('Pilih petugas yang melayani antrian'),
                        DateTimePicker::make('waktu_dipanggil')
                            ->label('Waktu Dipanggil')
                            ->placeholder('Pilih Waktu Dipanggil')
                            ->native(false)
                            ->helperText('Isi saat antrian mulai dipanggil'),

                        DateTimePicker::make('waktu_selesai')
                            ->label('Waktu Selesai')
                            ->placeholder('Pilih Waktu Selesai')
                            ->native(false)
                            ->helperText('Isi saat antrian selesai dilayani'),
                    ]),
            ]);
    }
}
