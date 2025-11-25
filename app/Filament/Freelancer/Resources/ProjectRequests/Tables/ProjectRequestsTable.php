<?php

namespace App\Filament\Freelancer\Resources\ProjectRequests\Tables;

use App\Filament\Freelancer\Resources\Chats\ChatResource;
use App\Filament\Freelancer\Resources\ProjectRequests\ProjectRequestResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use App\Models\ProjectRequest;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project.title')
                    ->label('Project')
                    ->sortable(),
                TextColumn::make('project.status')
                    ->label('Project Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Request Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('requested_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->button(),
                Action::make('chat')
                    ->button()
                    ->color('success')
                    ->icon(Heroicon::ChatBubbleBottomCenterText)
                    ->url(fn(ProjectRequest $record) => ChatResource::getUrl(name: 'view', panel: 'freelancer', parameters: ['record' => $record->project?->chat?->id]))
                    ->visible(fn(ProjectRequest $record) => $record->project?->chat?->id),
                Action::make('start')
                    ->button()
                    ->label('Start')
                    ->color(Color::Blue)
                    ->icon(Heroicon::Play)
                    ->iconPosition(IconPosition::After)
                    ->requiresConfirmation()
                    ->modalHeading(fn(ProjectRequest $record) => 'Start Project')
                    ->modalDescription(fn(ProjectRequest $record) => 'Are you sure you want to start this project?')
                    ->action(function (ProjectRequest $record) {
                        $record->project->update([
                            'status' => \App\Enums\ProjectStatus::IN_PROGRESS,
                        ]);

                        Notification::make()
                            ->title("Job for {$record->project->title} in progress by {$record->user->name}")
                            ->success()
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(ProjectResource::getUrl(name: 'view', panel: 'admin', parameters: ['record' => $record->project]))
                                    ->markAsRead(),
                            ])
                            ->sendToDatabase($record->project->postedBy);
                    })
                    ->visible(function (ProjectRequest $record) {
                        return $record->project->status == \App\Enums\ProjectStatus::ASSIGNED;
                    })
            ])
            ->toolbarActions([

            ]);
    }
}
