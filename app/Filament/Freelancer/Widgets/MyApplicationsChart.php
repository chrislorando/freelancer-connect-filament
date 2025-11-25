<?php

namespace App\Filament\Freelancer\Widgets;

use App\Enums\ProjectRequestStatus;
use App\Models\ProjectRequest;
use Filament\Widgets\ChartWidget;

class MyApplicationsChart extends ChartWidget
{
    protected ?string $heading = 'My Applications Status';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $userId = auth()->id();

        $pending = ProjectRequest::where('user_id', $userId)
            ->where('status', ProjectRequestStatus::PENDING)
            ->count();

        $accepted = ProjectRequest::where('user_id', $userId)
            ->where('status', ProjectRequestStatus::ACCEPTED)
            ->count();

        $rejected = ProjectRequest::where('user_id', $userId)
            ->where('status', ProjectRequestStatus::REJECTED)
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Applications',
                    'data' => [$pending, $accepted, $rejected],
                    'backgroundColor' => [
                        'rgba(251, 191, 36, 0.8)',   // Yellow - Pending
                        'rgba(34, 197, 94, 0.8)',    // Green - Accepted
                        'rgba(239, 68, 68, 0.8)',    // Red - Rejected
                    ],
                    'borderColor' => [
                        'rgb(251, 191, 36)',
                        'rgb(34, 197, 94)',
                        'rgb(239, 68, 68)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => ['Pending', 'Accepted', 'Rejected'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
