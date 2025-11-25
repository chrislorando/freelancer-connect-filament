<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\StatsOverview::class,
            \App\Filament\Widgets\ProjectStatusComparisonChart::class,
            \App\Filament\Widgets\DeadlineTrackingChart::class,
            \App\Filament\Widgets\ProjectsTrendChart::class,
            \App\Filament\Widgets\RequestsTrendChart::class,
            \App\Filament\Widgets\ProjectsChart::class,
            \App\Filament\Widgets\ProjectsByTypeChart::class,
        ];
    }
}