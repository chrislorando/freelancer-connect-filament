<?php

namespace App\Filament\Widgets;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Filament\Widgets\ChartWidget;

class DeadlineTrackingChart extends ChartWidget
{
    protected ?string $heading = 'Deadline Status';

    protected static ?int $sort = 6;


    protected function getData(): array
    {
        $now = now();

        // Active projects only (not completed or cancelled)
        $activeStatuses = [
            ProjectStatus::OPEN,
            ProjectStatus::ASSIGNED,
            ProjectStatus::IN_PROGRESS,
        ];

        $overdue = Project::whereIn('status', $activeStatuses)
            ->where('deadline', '<', $now)
            ->count();

        $dueThisWeek = Project::whereIn('status', $activeStatuses)
            ->whereBetween('deadline', [$now, $now->copy()->addWeek()])
            ->count();

        $dueThisMonth = Project::whereIn('status', $activeStatuses)
            ->whereBetween('deadline', [$now->copy()->addWeek(), $now->copy()->addMonth()])
            ->count();

        $future = Project::whereIn('status', $activeStatuses)
            ->where('deadline', '>', $now->copy()->addMonth())
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Active Projects',
                    'data' => [$overdue, $dueThisWeek, $dueThisMonth, $future],
                    'backgroundColor' => [
                        'rgba(239, 68, 68, 0.8)',    // Red - Overdue
                        'rgba(251, 191, 36, 0.8)',   // Yellow - This Week
                        'rgba(59, 130, 246, 0.8)',   // Blue - This Month
                        'rgba(34, 197, 94, 0.8)',    // Green - Future
                    ],
                    'borderColor' => [
                        'rgb(239, 68, 68)',
                        'rgb(251, 191, 36)',
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => ['Overdue', 'Due This Week', 'Due This Month', 'Future'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
