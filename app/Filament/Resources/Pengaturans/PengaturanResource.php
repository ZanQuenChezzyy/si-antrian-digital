<?php

namespace App\Filament\Resources\Pengaturans;

use App\Filament\Resources\Pengaturans\Pages\ManagePengaturans;
use App\Models\Pengaturan;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PengaturanResource extends Resource
{
    protected static ?string $model = Pengaturan::class;

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Cog6Tooth;
    protected static ?string $recordTitleAttribute = 'nilai';
    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return 'Pengaturan';
    }

    public static function getModelLabel(): string
    {
        return 'Pengaturan';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Pengaturan';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('nilai')
                    ->label('Nilai Pengaturan')
                    ->required()
                    ->placeholder('Masukkan nilai pengaturan di sini')
                    ->helperText('Contoh: true, 15, "Aktif", dll')
                    ->columnSpanFull(),

                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->placeholder('Deskripsikan fungsi pengaturan ini')
                    ->helperText('Opsional, agar mudah diingat')
                    ->columnSpanFull(),
            ]);
    }

    // Infolist Pengaturan
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kunci')
                    ->label('Kunci Pengaturan')
                    ->searchable(),

                TextEntry::make('nilai')
                    ->label('Nilai')
                    ->columnSpanFull(),

                TextEntry::make('deskripsi')
                    ->label('Deskripsi')
                    ->placeholder('-')
                    ->columnSpanFull(),

                TextEntry::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-'),

                TextEntry::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-'),
            ]);
    }

    // Table Pengaturan
    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('kunci')
            ->columns([
                TextColumn::make('kunci')
                    ->label('Kunci')
                    ->searchable()
                    ->extraAttributes(['class' => 'font-bold text-blue-600']),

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
            ->filters([
                // bisa ditambah filter misal berdasarkan kunci tertentu
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->label('Lihat')->icon('heroicon-o-eye'),
                    EditAction::make()->label('Edit')->icon('heroicon-o-pencil'),
                    DeleteAction::make()->label('Hapus')->icon('heroicon-o-trash'),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePengaturans::route('/'),
        ];
    }
}
