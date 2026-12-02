<?php

namespace App\Filament\DeskWidgets;

use App\Models\LifeMilestone;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Milestones', (string) LifeMilestone::query()->count())
                ->description('Milemark records')
                ->color('primary'),
        ];
    }
}
