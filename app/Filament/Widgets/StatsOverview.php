<?php

namespace App\Filament\Widgets;

use App\Models\Antrian;
use App\Models\Layanan;
use App\Models\Loket;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        return [
            Stat::make('Antrian Hari Ini', Antrian::whereDate('created_at', now())->count())
                ->description('5% increase dari kemarin')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Loket Aktif', Loket::where('aktif', 1)->count())
                ->description('Semua loket siap melayani')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('primary'),

            Stat::make('Total Layanan', Layanan::count())
                ->description('1 layanan baru ditambahkan')
                ->descriptionIcon('heroicon-m-plus-circle')
                ->color('warning'),
        ];
    }
}
