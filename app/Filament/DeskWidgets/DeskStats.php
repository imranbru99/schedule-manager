<?php

namespace App\Filament\DeskWidgets;

use App\Models\ScheduleRow;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Schedule', (string) ScheduleRow::query()->count())
                ->description('Dayorder records')
                ->color('primary'),
        ];
    }
}
