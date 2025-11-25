<?php

namespace App\Filament\Freelancer\Resources\ProjectRequests\Pages;

use App\Enums\ProjectRequestStatus;
use App\Filament\Freelancer\Resources\ProjectRequests\ProjectRequestResource;
use App\Models\ProjectRequest;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListProjectRequests extends ListRecords
{
    protected static string $resource = ProjectRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [];

        foreach (ProjectRequestStatus::cases() as $status) {
            $tabs[str($status->value)->slug()->toString()] = Tab::make($status->getLabel())
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', $status))
                ->badge(fn() => ProjectRequest::where('status', $status)->where('user_id', auth()->id())->count())
                ->badgeColor($status->getColor());
        }

        return $tabs;
    }
}
