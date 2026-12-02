<?php

namespace App\Filament\DeskWidgets;

use App\Models\TodoItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Inbox', (string) TodoItem::query()->count())
                ->description('Plainlist records')
                ->color('primary'),
        ];
    }
}
