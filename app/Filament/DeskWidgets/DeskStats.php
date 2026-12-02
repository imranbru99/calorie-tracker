<?php

namespace App\Filament\DeskWidgets;

use App\Models\CalorieBite;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Calories', (string) CalorieBite::query()->count())
                ->description('Kcallog records')
                ->color('primary'),
        ];
    }
}
