<?php

namespace App\Filament\Resources\Antrians\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class AntriansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('5s')
            ->defaultGroup(
                Group::make('created_at')
                    ->titlePrefixedWithLabel(false)
                    ->getTitleFromRecordUsing(function ($record) {
                        return \Carbon\Carbon::parse($record->created_at)->translatedFormat('d F Y');
                    })
            )
            ->modifyQueryUsing(function ($query) {
                $user = Auth::user();

                // Filter status: hanya aktif
                $query->whereIn('status', [
                    \App\Enums\StatusAntrian::MENUNGGU,
                    \App\Enums\StatusAntrian::DIPANGGIL,
                    \App\Enums\StatusAntrian::DILAYANI,
                ]);

                // Filter berdasarkan hari (sesuaikan dengan filter SelectFilter)
                if (request()->filled('tableFilters.day')) {
                    $day = request()->input('tableFilters.day');
                    if ($day === 'today') {
                        $query->whereDate('created_at', now());
                    } elseif ($day === 'yesterday') {
                        $query->whereDate('created_at', now()->subDay());
                    } // 'all' tidak perlu filter
                } else {
                    // default: hari ini
                    $query->whereDate('created_at', now());
                }

                // Filter berdasarkan role
                if ($user->hasRole('Petugas')) {
                    // hanya tampilkan loket miliknya
                    $query->where('loket_id', $user->loket_id);
                }

                // Custom sorting: status, nomor_antrian
                $query->orderByRaw("
                    CASE status
                        WHEN '" . \App\Enums\StatusAntrian::DIPANGGIL->value . "' THEN 1
                        WHEN '" . \App\Enums\StatusAntrian::DILAYANI->value . "' THEN 2
                        WHEN '" . \App\Enums\StatusAntrian::MENUNGGU->value . "' THEN 3
                        ELSE 4
                    END ASC,
                    nomor_antrian ASC
                ");
            })
            ->columns([
                TextColumn::make('nomor_antrian')
                    ->label('Nomor Antrian')
                    ->searchable()
                    ->sortable()
                    ->extraAttributes(fn($record) => [
                        'class' => 'font-bold text-lg text-blue-500'
                    ]),

                TextColumn::make('layanan.nama')
                    ->label('Layanan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('loket.nama')
                    ->label('Loket')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('dilayani_oleh')
                    ->label('Petugas')
                    ->formatStateUsing(fn($state, $record) => $record->petugas?->name ?? 'Belum ditentukan')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable()
                    ->color(fn($state) => match ($state) {
                        \App\Enums\StatusAntrian::MENUNGGU => 'warning',   // kuning
                        \App\Enums\StatusAntrian::DIPANGGIL => 'primary', // biru
                        \App\Enums\StatusAntrian::DILAYANI => 'success',  // hijau
                        \App\Enums\StatusAntrian::SELESAI => 'gray', // abu-abu
                        \App\Enums\StatusAntrian::DILEWATI => 'danger',   // merah
                        default => 'gray',
                    })
                    ->formatStateUsing(fn($state) => match ($state) {
                        \App\Enums\StatusAntrian::MENUNGGU => 'Menunggu',
                        \App\Enums\StatusAntrian::DIPANGGIL => 'Dipanggil',
                        \App\Enums\StatusAntrian::DILAYANI => 'Dilayani',
                        \App\Enums\StatusAntrian::SELESAI => 'Selesai',
                        \App\Enums\StatusAntrian::DILEWATI => 'Dilewati',
                        default => $state,
                    }),

                TextColumn::make('waktu_dipanggil')
                    ->label('Waktu Dipanggil')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Tidak Ada Data')
                    ->sortable(),

                TextColumn::make('waktu_selesai')
                    ->label('Waktu Selesai')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Tidak Ada Data')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('day')
                    ->label('Hari')
                    ->options([
                        'today' => 'Hari Ini',
                        'yesterday' => 'Kemarin',
                        'all' => 'Semua Hari',
                    ])
                    ->native(false)
                    ->query(function ($query, $value) {
                        if ($value === 'today') {
                            $query->whereDate('created_at', now());
                        } elseif ($value === 'yesterday') {
                            $query->whereDate('created_at', now()->subDay());
                        } elseif ($value === 'all') {
                            // tidak ada whereDate, ambil semua
                        }
                    }),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'finished' => 'Selesai',
                    ])
                    ->native(false)
                    ->query(function ($query, $value) {
                        if ($value === 'active') {
                            $query->whereIn('status', [
                                \App\Enums\StatusAntrian::MENUNGGU,
                                \App\Enums\StatusAntrian::DIPANGGIL,
                                \App\Enums\StatusAntrian::DILAYANI,
                            ]);
                        } elseif ($value === 'finished') {
                            $query->whereIn('status', [
                                \App\Enums\StatusAntrian::SELESAI,
                                \App\Enums\StatusAntrian::DILEWATI,
                            ]);
                        }
                    })
            ], FiltersLayout::Modal)
            ->recordActions([
                Action::make('Panggil')
                    ->label('Panggil')
                    ->icon('heroicon-o-bell')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status === \App\Enums\StatusAntrian::MENUNGGU)
                    ->action(function ($record, $data, $livewire) {
                        $record->update([
                            'status' => \App\Enums\StatusAntrian::DIPANGGIL,
                            'waktu_dipanggil' => now(),
                            'dilayani_oleh' => Auth::id(),
                        ]);
                    }),

                Action::make('Layani')
                    ->label('Layani')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status === \App\Enums\StatusAntrian::DIPANGGIL)
                    ->action(function ($record) {
                        $record->update([
                            'status' => \App\Enums\StatusAntrian::DILAYANI,
                            'waktu_dipanggil' => $record->waktu_dipanggil ?? now(),
                            'dilayani_oleh' => $record->dilayani_oleh ?? Auth::id(),
                        ]);
                    }),

                Action::make('Lewati')
                    ->label('Lewati')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status === \App\Enums\StatusAntrian::DIPANGGIL)
                    ->action(function ($record) {
                        $record->update([
                            'status' => \App\Enums\StatusAntrian::DILEWATI,
                        ]);
                    }),

                Action::make('Selesai')
                    ->label('Selesai')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status === \App\Enums\StatusAntrian::DILAYANI)
                    ->action(function ($record) {
                        $record->update([
                            'status' => \App\Enums\StatusAntrian::SELESAI,
                            'waktu_selesai' => now(),
                        ]);
                    }),
                ActionGroup::make([
                    ViewAction::make()
                        ->label('Lihat')
                        ->icon('heroicon-o-eye'),

                    EditAction::make()
                        ->label('Edit')
                        ->icon('heroicon-o-pencil'),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
