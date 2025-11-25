<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Chats\ChatResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use App\Models\ProjectRequest;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->icon(Heroicon::Pencil),
            Action::make('chat')
                ->button()
                ->icon(Heroicon::ChatBubbleBottomCenterText)
                ->color('success')
                ->url(fn(Project $record) => ChatResource::getUrl(name: 'view', panel: 'admin', parameters: ['record' => $record?->chat?->id]))
                ->visible(fn(Project $record) => $record?->chat?->id),
        ];
    }
}
