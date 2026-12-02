<?php

namespace App\Filament\DeskWidgets;

use App\Models\ArchivedTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Archive', (string) ArchivedTask::query()->count())
                ->description('Oldtasks records')
                ->color('primary'),
        ];
    }
}
