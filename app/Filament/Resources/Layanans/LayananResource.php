<?php

namespace App\Filament\Resources\Layanans;

use App\Filament\Resources\Layanans\Pages\ManageLayanans;
use App\Models\Layanan;
use BackedEnum;
use UnitEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LayananResource extends Resource
{
    protected static ?string $model = Layanan::class;
    protected static string|UnitEnum|null $navigationGroup = 'Master Data';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::RectangleStack;
    protected static ?string $recordTitleAttribute = 'nama';
    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return 'Layanan';
    }

    public static function getModelLabel(): string
    {
        return 'Layanan';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Layanan';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2) // 2 kolom
                    ->schema([
                        TextInput::make('kode')
                            ->label('Kode Layanan')
                            ->placeholder('Contoh: L001')
                            ->required()
                            ->columnSpan(1)
                            ->helperText('Kode unik untuk layanan'),

                        TextInput::make('nama')
                            ->label('Nama Layanan')
                            ->placeholder('Nama layanan')
                            ->required()
                            ->columnSpan(1)
                            ->helperText('Nama layanan yang ditampilkan di antrian'),

                        TextInput::make('awalan')
                            ->label('Awalan Nomor Antrian')
                            ->placeholder('Contoh: A')
                            ->required()
                            ->columnSpan(1)
                            ->helperText('Huruf awal untuk nomor antrian'),

                        TextInput::make('estimasi_waktu')
                            ->label('Estimasi Waktu (menit)')
                            ->numeric()
                            ->placeholder('Contoh: 15')
                            ->required()
                            ->columnSpan(1)
                            ->helperText('Estimasi lama layanan dalam menit'),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->required()
                            ->columnSpan(2)
                            ->helperText('Apakah layanan ini aktif untuk antrian sekarang?'),
                    ])->columnSpanFull(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kode')->label('Kode Layanan')->icon('heroicon-o-hashtag'),
                TextEntry::make('nama')->label('Nama Layanan')->icon('heroicon-o-document-text'),
                TextEntry::make('awalan')->label('Awalan Antrian')->icon('heroicon-o-identifier'),
                TextEntry::make('estimasi_waktu')->label('Estimasi Waktu (menit)')->numeric(),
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

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama')
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->extraAttributes(['class' => 'font-semibold text-blue-600']),

                TextColumn::make('nama')
                    ->label('Nama Layanan')
                    ->searchable()
                    ->sortable()
                    ->extraAttributes(['class' => 'font-bold']),

                TextColumn::make('awalan')
                    ->label('Awalan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('estimasi_waktu')
                    ->label('Estimasi (menit)')
                    ->numeric()
                    ->sortable()
                    ->extraAttributes(['class' => 'text-center']),

                IconColumn::make('aktif')
                    ->label('Aktif')
                    ->boolean()
                    ->trueIcon('heroicon-s-check-circle')
                    ->falseIcon('heroicon-s-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->label('Lihat')->icon('heroicon-o-eye'),
                    EditAction::make()->label('Edit')->icon('heroicon-o-pencil'),
                    DeleteAction::make()->label('Hapus')->icon('heroicon-o-trash')->requiresConfirmation(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLayanans::route('/'),
        ];
    }
}
