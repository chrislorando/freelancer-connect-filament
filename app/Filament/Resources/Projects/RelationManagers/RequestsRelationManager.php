<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use App\Enums\ProjectRequestStatus;
use App\Enums\ProjectStatus;
use App\Filament\Freelancer\Resources\ProjectRequests\ProjectRequestResource;
use App\Filament\Freelancer\Resources\Projects\ProjectResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RequestsRelationManager extends RelationManager
{
    protected static string $relationship = 'requests';

    protected static ?string $title = 'Project Requests';

    protected static ?string $recordTitleAttribute = 'user.name';

    public function table(Table $table): Table
    {
        return $table
            ->heading(null)
            ->columns([
                TextColumn::make('user.name')
                    ->label('Freelancer')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->user->email),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn($state) => $state->getColor())
                    ->sortable(),

                TextColumn::make('requested_at')
                    ->label('Requested At')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),

                TextColumn::make('notes')
                    ->limit(50)
                    ->placeholder('No notes'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(ProjectRequestStatus::class)
            ])
            ->headerActions([
                // Biasanya request dibuat dari sisi freelancer, jadi tidak perlu create action
            ])
            ->recordActions([
                // ViewAction::make(),
                Action::make('accept')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status === ProjectRequestStatus::PENDING)
                    ->action(function ($record) {
                        // Update request status
                        $record->update([
                            'status' => ProjectRequestStatus::ACCEPTED,
                        ]);

                        // Assign project to user and update status to ASSIGNED
                        $record->project->update([
                            'assigned_to' => $record->user_id,
                            'assigned_at' => now(),
                            'status' => ProjectStatus::ASSIGNED,
                        ]);

                        Notification::make()
                            ->title("Your request for {$record->project->title} has been accepted")
                            ->success()
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(ProjectRequestResource::getUrl(name: 'index', panel: 'freelancer') . '?tab=accepted')
                                    ->markAsRead(),
                            ])
                            ->sendToDatabase($record->user);

                        // Refresh the owner record (project)
                        $this->getOwnerRecord()->refresh();
                    })
                    ->successNotificationTitle('Request accepted and project assigned to freelancer'),

                Action::make('reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status === ProjectRequestStatus::PENDING)
                    ->action(function ($record) {
                        $record->update([
                            'status' => ProjectRequestStatus::REJECTED,
                        ]);

                        Notification::make()
                            ->title("Your request for {$record->project->title} has been rejected")
                            ->danger()
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(ProjectRequestResource::getUrl(name: 'index', panel: 'freelancer') . '?tab=rejected')
                                    ->markAsRead(),
                            ])
                            ->sendToDatabase($record->user);
                    })
                    ->successNotificationTitle('Request rejected'),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ])
            ->defaultSort('requested_at', 'desc');
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('Freelancer'),

                TextEntry::make('user.email')
                    ->label('Email'),

                TextEntry::make('status')
                    ->badge()
                    ->color(fn($state) => $state->getColor()),

                TextEntry::make('requested_at')
                    ->dateTime('M d, Y H:i'),

                TextEntry::make('notes')
                    ->columnSpanFull()
                    ->placeholder('No notes provided'),

                TextEntry::make('created_at')
                    ->dateTime(),

                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
