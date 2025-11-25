<?php

namespace App\Filament\Widgets;

use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Project;
use App\Models\ProjectRequest;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Projects', Project::count())
                ->description('All projects in the system')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),

            Stat::make('Active Projects', Project::where('status', ProjectStatus::OPEN)->count())
                ->description('Projects currently open')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('warning'),

            Stat::make('Completed Projects', Project::where('status', ProjectStatus::COMPLETED)->count())
                ->description('Successfully completed')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Total Freelancers', User::where('role', UserRole::FREELANCER)->count())
                ->description('Registered freelancers')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Total Admins', User::where('role', UserRole::ADMIN)->count())
                ->description('System administrators')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('primary'),

            Stat::make('Pending Requests', ProjectRequest::where('status', \App\Enums\ProjectRequestStatus::PENDING)->count())
                ->description('Awaiting review')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
