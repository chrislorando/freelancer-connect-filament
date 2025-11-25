<?php

namespace App\Filament\Freelancer\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function getWidgets(): array
    {
        return [
            \App\Filament\Freelancer\Widgets\FreelancerStatsOverview::class,
            \App\Filament\Freelancer\Widgets\MyApplicationsChart::class,
            \App\Filament\Freelancer\Widgets\EarningsTrendChart::class,
        ];
    }
}