<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use App\Models\ProjectType;
use Filament\Widgets\ChartWidget;

class ProjectsByTypeChart extends ChartWidget
{
    protected ?string $heading = 'Projects by Type';

    protected static ?int $sort = 6;

    protected function getData(): array
    {
        // Get all active project types with their project counts
        $projectTypes = ProjectType::where('is_active', true)
            ->withCount('projects')
            ->orderBy('projects_count', 'desc')
            ->get();

        $labels = [];
        $data = [];
        $backgroundColors = [];
        $borderColors = [];

        foreach ($projectTypes as $type) {
            $labels[] = $type->name;
            $data[] = $type->projects_count;

            // Use the color from the project type, or generate a default color
            $color = $type->color ?? $this->generateColor($type->id);

            // Convert hex color to rgba for background
            $rgb = $this->hexToRgb($color);
            $backgroundColors[] = "rgba({$rgb['r']}, {$rgb['g']}, {$rgb['b']}, 0.8)";
            $borderColors[] = $color;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Projects',
                    'data' => $data,
                    'backgroundColor' => $backgroundColors,
                    'borderColor' => $borderColors,
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    /**
     * Convert hex color to RGB
     */
    private function hexToRgb(string $hex): array
    {
        // Remove # if present
        $hex = ltrim($hex, '#');

        // Convert to RGB
        if (strlen($hex) === 3) {
            $r = hexdec(str_repeat(substr($hex, 0, 1), 2));
            $g = hexdec(str_repeat(substr($hex, 1, 1), 2));
            $b = hexdec(str_repeat(substr($hex, 2, 1), 2));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }

        return ['r' => $r, 'g' => $g, 'b' => $b];
    }

    /**
     * Generate a color based on ID
     */
    private function generateColor(int $id): string
    {
        $colors = [
            '#3b82f6', // Blue
            '#ef4444', // Red
            '#10b981', // Green
            '#f59e0b', // Amber
            '#8b5cf6', // Purple
            '#ec4899', // Pink
            '#14b8a6', // Teal
            '#f97316', // Orange
        ];

        return $colors[$id % count($colors)];
    }
}
