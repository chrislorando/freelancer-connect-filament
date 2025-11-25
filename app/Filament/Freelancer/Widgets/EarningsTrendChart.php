<?php

namespace App\Filament\Freelancer\Widgets;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class EarningsTrendChart extends ChartWidget
{
    protected ?string $heading = 'Completed Projects (Last 6 Months)';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $userId = auth()->id();

        $data = Trend::query(
            Project::query()
                ->where('assigned_to', $userId)
                ->where('status', ProjectStatus::COMPLETED)
        )
            ->between(
                start: now()->subMonths(6),
                end: now(),
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Completed Projects',
                    'data' => $data->map(fn(TrendValue $value) => $value->aggregate),
                    'borderColor' => 'rgb(34, 197, 94)',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $data->map(fn(TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
