<?php

namespace App\Filament\Widgets;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectsChart extends ChartWidget
{
    protected ?string $heading = 'Projects Overview';

    protected static ?int $sort = 2;


    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Projects by Status',
                    'data' => [
                        Project::where('status', ProjectStatus::OPEN)->count(),
                        Project::where('status', ProjectStatus::ASSIGNED)->count(),
                        Project::where('status', ProjectStatus::IN_PROGRESS)->count(),
                        Project::where('status', ProjectStatus::COMPLETED)->count(),
                        Project::where('status', ProjectStatus::CANCELLED)->count(),
                    ],
                    'backgroundColor' => [
                        'rgb(59, 130, 246)',  // Blue - Open
                        'rgb(251, 191, 36)',  // Yellow - Assigned
                        'rgb(168, 85, 247)',  // Purple - In Progress
                        'rgb(34, 197, 94)',   // Green - Completed
                        'rgb(239, 68, 68)',   // Red - Cancelled
                    ],
                ],
            ],
            'labels' => ['Open', 'Assigned', 'In Progress', 'Completed', 'Cancelled'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
