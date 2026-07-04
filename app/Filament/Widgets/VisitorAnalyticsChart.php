<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class VisitorAnalyticsChart extends ChartWidget
{
    protected static ?string $heading = 'Visitor Analytics';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Visitors',
                    'data' => [4320, 5200, 4800, 6100, 5900, 8200, 9500],
                    'borderColor' => '#0053db', // primary-inverse or similar custom color
                    'backgroundColor' => 'rgba(0, 83, 219, 0.2)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
