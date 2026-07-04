<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class RecentActivityWidget extends Widget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];
    
    protected static string $view = 'filament.widgets.recent-activity';
}
