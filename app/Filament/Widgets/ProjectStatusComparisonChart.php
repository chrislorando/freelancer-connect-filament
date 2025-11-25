<?php

namespace App\Filament\Widgets;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectStatusComparisonChart extends ChartWidget
{
    protected ?string $heading = 'Project Status Comparison';

    protected static ?int $sort = 5;



    protected function getData(): array
    {
        $inProgress = Project::where('status', ProjectStatus::IN_PROGRESS)->count();
        $completed = Project::where('status', ProjectStatus::COMPLETED)->count();
        $assigned = Project::where('status', ProjectStatus::ASSIGNED)->count();
        $open = Project::where('status', ProjectStatus::OPEN)->count();

        return [
            'datasets' => [
                [
                    'label' => 'Projects',
                    'data' => [$open, $assigned, $inProgress, $completed],
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',   // Blue - Open
                        'rgba(251, 191, 36, 0.8)',   // Yellow - Assigned
                        'rgba(168, 85, 247, 0.8)',   // Purple - In Progress
                        'rgba(34, 197, 94, 0.8)',    // Green - Completed
                    ],
                    'borderColor' => [
                        'rgb(59, 130, 246)',
                        'rgb(251, 191, 36)',
                        'rgb(168, 85, 247)',
                        'rgb(34, 197, 94)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => ['Open', 'Assigned', 'In Progress', 'Completed'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
