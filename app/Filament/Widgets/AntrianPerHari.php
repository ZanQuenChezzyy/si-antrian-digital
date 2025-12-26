<?php

namespace App\Filament\Widgets;

use App\Models\Antrian;
use App\Models\Layanan;
use Filament\Widgets\ChartWidget;

class AntrianPerHari extends ChartWidget
{
    protected ?string $heading = 'Jumlah Antrian per Layanan';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $layanans = Layanan::all();
        $labels = $layanans->pluck('nama')->toArray();

        $data = $layanans->map(function ($layanan) {
            return Antrian::where('layanan_id', $layanan->id)
                ->whereDate('created_at', now())
                ->count();
        })->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Antrian Hari Ini',
                    'data' => $data,
                    'backgroundColor' => '#4ade80', // hijau
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
