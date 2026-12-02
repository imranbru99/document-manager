<?php

namespace App\Filament\DeskWidgets;

use App\Models\DocFile;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Documents', (string) DocFile::query()->count())
                ->description('Docshelf records')
                ->color('primary'),
        ];
    }
}
