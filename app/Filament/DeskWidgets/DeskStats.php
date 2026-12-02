<?php

namespace App\Filament\DeskWidgets;

use App\Models\OpenLead;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Leads', (string) OpenLead::query()->count())
                ->description('Leadline records')
                ->color('primary'),
        ];
    }
}
