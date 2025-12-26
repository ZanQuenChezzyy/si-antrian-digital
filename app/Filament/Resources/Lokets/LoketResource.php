<?php

namespace App\Filament\Resources\Lokets;

use App\Filament\Resources\Lokets\Pages\CreateLoket;
use App\Filament\Resources\Lokets\Pages\EditLoket;
use App\Filament\Resources\Lokets\Pages\ListLokets;
use App\Filament\Resources\Lokets\Pages\ViewLoket;
use App\Filament\Resources\Lokets\Schemas\LoketForm;
use App\Filament\Resources\Lokets\Schemas\LoketInfolist;
use App\Filament\Resources\Lokets\Tables\LoketsTable;
use App\Models\Loket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LoketResource extends Resource
{
    protected static ?string $model = Loket::class;
    protected static string|UnitEnum|null $navigationGroup = 'Master Data';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Squares2x2;
    protected static ?string $recordTitleAttribute = 'nama';
    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return 'Loket';
    }

    public static function getModelLabel(): string
    {
        return 'Loket';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Loket';
    }

    public static function form(Schema $schema): Schema
    {
        return LoketForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LoketInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LoketsTable::configure($table);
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
            'index' => ListLokets::route('/'),
            'create' => CreateLoket::route('/create'),
            'view' => ViewLoket::route('/{record}'),
            'edit' => EditLoket::route('/{record}/edit'),
        ];
    }
}
