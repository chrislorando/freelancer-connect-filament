<?php

namespace App\Filament\Freelancer\Resources\Projects\Pages;

use App\Filament\Freelancer\Resources\Projects\ProjectResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProjects extends ListRecords
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
            Action::make('saved_job')->label('Saved Jobs')->icon('heroicon-o-heart')->button(),
        ];
    }

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return \App\Models\Project::query()
            ->where('status', \App\Enums\ProjectStatus::OPEN);
    }
}
