<?php

namespace App\Filament\Freelancer\Resources\ProjectRequests\Pages;

use App\Filament\Freelancer\Resources\Chats\ChatResource;
use App\Filament\Freelancer\Resources\ProjectRequests\ProjectRequestResource;
use App\Models\ProjectRequest;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewProjectRequest extends ViewRecord
{
    protected static string $resource = ProjectRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
            Action::make('chat')
                ->button()
                ->color('success')
                ->icon(Heroicon::ChatBubbleBottomCenterText)
                ->url(fn(ProjectRequest $record) => ChatResource::getUrl(name: 'view', panel: 'freelancer', parameters: ['record' => $record->project?->chat?->id]))
                ->visible(fn(ProjectRequest $record) => $record->project?->chat?->id),
        ];
    }
}
