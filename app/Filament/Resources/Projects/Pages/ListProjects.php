<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Enums\ProjectStatus;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListProjects extends ListRecords
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [
            'all' => Tab::make('All')
                ->badge(fn() => Project::count()),
        ];

        foreach (ProjectStatus::cases() as $status) {
            $tabs[str($status->value)->slug()->toString()] = Tab::make($status->getLabel())
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', $status))
                ->badge(fn() => Project::where('status', $status)->count())
                ->badgeColor($status->getColor());
        }

        return $tabs;
    }
}
