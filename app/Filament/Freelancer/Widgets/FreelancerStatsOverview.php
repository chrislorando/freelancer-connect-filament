<?php

namespace App\Filament\Freelancer\Widgets;

use App\Enums\ProjectRequestStatus;
use App\Models\Project;
use App\Models\ProjectRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FreelancerStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $userId = auth()->id();

        return [
            Stat::make('Available Projects', Project::where('status', \App\Enums\ProjectStatus::OPEN)->count())
                ->description('Open projects you can apply to')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('info')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),

            Stat::make('My Applications', ProjectRequest::where('user_id', $userId)->count())
                ->description('Total applications submitted')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make('Pending', ProjectRequest::where('user_id', $userId)
                ->where('status', ProjectRequestStatus::PENDING)
                ->count())
                ->description('Awaiting response')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Accepted', ProjectRequest::where('user_id', $userId)
                ->where('status', ProjectRequestStatus::ACCEPTED)
                ->count())
                ->description('Applications accepted')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Active Projects', Project::where('assigned_to', $userId)
                ->whereIn('status', [
                    \App\Enums\ProjectStatus::ASSIGNED,
                    \App\Enums\ProjectStatus::IN_PROGRESS,
                ])
                ->count())
                ->description('Currently working on')
                ->descriptionIcon('heroicon-m-rocket-launch')
                ->color('info'),

            Stat::make('Completed', Project::where('assigned_to', $userId)
                ->where('status', \App\Enums\ProjectStatus::COMPLETED)
                ->count())
                ->description('Successfully finished')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('success'),
        ];
    }
}
