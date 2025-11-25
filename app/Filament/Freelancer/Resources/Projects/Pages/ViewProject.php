<?php

namespace App\Filament\Freelancer\Resources\Projects\Pages;

use App\Filament\Freelancer\Resources\Projects\ProjectResource;
use App\Models\Project;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
            Action::make('apply')
                ->button()
                ->label('Request')
                ->color('primary')
                ->icon(Heroicon::PaperAirplane)
                ->iconPosition(IconPosition::After)
                ->visible(fn(Project $record) => !$record->applied)
                ->requiresConfirmation()
                ->modalHeading('Request for Project')
                ->modalDescription('Are you sure you want to request for this project?')
                ->action(function (Project $record) {
                    $postedBy = User::findOrFail($record->posted_by);
                    $freelancer = auth()->user()->name;

                    $record->apply();

                    Notification::make()
                        ->title("{$freelancer} requested for Project:{$record->title}")
                        ->success()
                        ->actions([
                            Action::make('view')
                                ->button()
                                ->url(ProjectResource::getUrl(name: 'view', panel: 'admin', parameters: ['record' => $record]))
                                ->markAsRead(),
                        ])
                        ->sendToDatabase($postedBy);
                })
                ->after(function () {
                    $this->record->refresh();
                }),

            Action::make('withdraw')
                ->button()
                ->label('Withdraw')
                ->color('warning')
                ->icon(Heroicon::XMark)
                ->iconPosition(IconPosition::After)
                ->visible(fn(Project $record) => $record->applied)
                ->requiresConfirmation()
                ->modalHeading('Withdraw from Project')
                ->modalDescription('Are you sure you want to withdraw from this project?')
                ->action(function (Project $record) {
                    $postedBy = User::findOrFail($record->posted_by);
                    $freelancer = auth()->user()->name;

                    $record->withdraw();

                    Notification::make()
                        ->title("{$freelancer} withdrew from Project:{$record->title}")
                        ->success()
                        ->actions([
                            Action::make('view')
                                ->button()
                                ->url(ProjectResource::getUrl(name: 'view', panel: 'admin', parameters: ['record' => $record]))
                                ->markAsRead(),
                        ])
                        ->sendToDatabase($postedBy);
                })


                ->disabled(function (Project $record) {
                    $applied = $record->applied;
                    // Disable if accepted or rejected
                    return $applied->status !== \App\Enums\ProjectRequestStatus::PENDING;
                })


                ->after(function () {
                    $this->record->refresh();
                })
        ];
    }
}
