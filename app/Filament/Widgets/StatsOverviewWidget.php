<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\Gallery;
use App\Models\Speaker;
use App\Models\Sponsor;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Events', Event::count())
                ->description('Active and upcoming events')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary')
                ->chart([7, 2, 10, 3, 15, 4, 17]),

            Stat::make('Total Speakers', Speaker::count())
                ->description('Confirmed speakers')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([1, 4, 2, 5, 4, 9, 12]),

            Stat::make('Total Sponsors', Sponsor::count())
                ->description('Partnering sponsors')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            Stat::make('Total Galleries', Gallery::count())
                ->description('Media albums')
                ->descriptionIcon('heroicon-m-photo')
                ->color('info'),

            Stat::make('Total Testimonials', Testimonial::count())
                ->description('User feedback')
                ->descriptionIcon('heroicon-m-chat-bubble-left-ellipsis')
                ->color('success'),
        ];
    }
}
