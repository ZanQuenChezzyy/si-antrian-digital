<?php

namespace App\Filament\Resources\Antrians;

use App\Filament\Resources\Antrians\Pages\CreateAntrian;
use App\Filament\Resources\Antrians\Pages\EditAntrian;
use App\Filament\Resources\Antrians\Pages\ListAntrians;
use App\Filament\Resources\Antrians\Pages\ViewAntrian;
use App\Filament\Resources\Antrians\Schemas\AntrianForm;
use App\Filament\Resources\Antrians\Schemas\AntrianInfolist;
use App\Filament\Resources\Antrians\Tables\AntriansTable;
use App\Models\Antrian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AntrianResource extends Resource
{
    protected static ?string $model = Antrian::class;
    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Antrian';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQueueList;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::QueueList;
    protected static ?string $recordTitleAttribute = 'nomor_antrian';
    protected static ?int $navigationSort = 5;

    public static function getNavigationLabel(): string
    {
        return 'Antrian';
    }

    public static function getModelLabel(): string
    {
        return 'Antrian';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Antrian';
    }

    public static function form(Schema $schema): Schema
    {
        return AntrianForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AntrianInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AntriansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAntrians::route('/'),
            'create' => CreateAntrian::route('/create'),
            'view' => ViewAntrian::route('/{record}'),
            'edit' => EditAntrian::route('/{record}/edit'),
        ];
    }
}
