<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use App\Enums\UserRole;
use App\Filament\Tables\Columns\RatingColumn;
use App\Models\ProjectInvitation;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class InvitationsRelationManager extends RelationManager
{
    protected static string $relationship = 'invitations';

    protected static ?string $title = 'Invitations';

    protected static ?string $recordTitleAttribute = 'user.name';

    // Override to show ALL freelancers, not just invited ones
    protected static bool $isLazy = false;

    protected function getTableQuery(): Builder
    {
        $project = $this->getOwnerRecord();

        // Query all freelancers with their invitation status
        return User::query()
            ->leftJoin('project_invitations', function ($join) use ($project) {
                $join->on('users.id', '=', 'project_invitations.user_id')
                    ->where('project_invitations.project_id', '=', $project->id);
            })
            ->where('users.role', '=', UserRole::FREELANCER)
            ->where('users.id', '!=', $project->posted_by)
            ->select([
                'users.id',  // Primary key from users table
                'users.id as freelancer_id',  // Alias for clarity in actions
                'users.name as freelancer_name',
                'users.email as freelancer_email',
                'users.phone',
                'users.avatar',
                'users.rating',
                'users.role',  // Required for RatingColumn
                'project_invitations.id as invitation_id',  // Rename to avoid conflict with users.id
                'project_invitations.project_id',
                'project_invitations.invited_at',
                'project_invitations.viewed_at',
                'project_invitations.is_excluded',
                'project_invitations.created_at',
                'project_invitations.updated_at',
            ]);
    }

    public function getTableRecordKey(mixed $record): string
    {
        // Use users.id as the unique key
        return (string) ($record->id ?? $record->freelancer_id);
    }

    public function table(Table $table): Table
    {
        $project = $this->getOwnerRecord();

        return $table
            ->heading(null)
            ->columns([
                // Split::make([
                ImageColumn::make('avatar')
                    ->circular()
                    ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->freelancer_name) . '&color=7F9CF5&background=EBF4FF&size=300')
                    ->grow(false),
                TextColumn::make('freelancer_name')
                    ->label('Name')
                    ->weight(FontWeight::Bold)
                    ->searchable()
                    ->sortable()
                    ->grow(false)
                    ->alignStart(),
                RatingColumn::make('rating')
                    ->sortable()
                    ->grow(false),


                TextColumn::make('phone')
                    ->icon('heroicon-m-phone')
                    ->grow(false),
                TextColumn::make('freelancer_email')
                    ->label('Email')
                    ->icon('heroicon-m-envelope')
                    ->grow(false),

                // ]),
            ])
            ->filters([])
            ->headerActions([
                Action::make('send_invitations')
                    ->label('Send Invitations')
                    ->icon('heroicon-o-paper-airplane')
                    ->iconPosition(IconPosition::After)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Send Invitations')
                    ->modalDescription('Send notification to all invited freelancers about this project?')
                    ->action(function () use ($project) {
                        // Get all invited freelancers (not excluded)
                        $invitations = ProjectInvitation::where('project_id', $project->id)
                            ->where('is_excluded', false)
                            ->whereNotNull('invited_at')
                            ->with('user')
                            ->get();

                        $count = 0;
                        foreach ($invitations as $invitation) {
                            if ($invitation->user) {
                                Notification::make()
                                    ->title("You've been invited to a project")
                                    ->body("You have been invited to: {$project->title}")
                                    ->success()
                                    ->actions([
                                        Action::make('view')
                                            ->button()
                                            ->url(route('filament.freelancer.resources.projects.view', ['record' => $project->slug]))
                                            ->markAsRead(),
                                    ])
                                    ->sendToDatabase($invitation->user);

                                $count++;
                            }
                        }

                        Notification::make()
                            ->title("Sent invitations to {$count} freelancer(s)")
                            ->success()
                            ->send();
                    }),
            ])
            ->recordActions([
                Action::make('toggle_invite')
                    ->label(fn($record) => $record->invitation_id !== null ? 'Remove' : 'Invite')
                    ->icon(fn($record) => $record->invitation_id !== null ? 'heroicon-o-x-mark' : 'heroicon-o-envelope')
                    ->color(fn($record) => $record->invitation_id !== null ? 'danger' : 'success')
                    ->action(function ($record) use ($project) {
                        if (!$record || !$record->id) {
                            Notification::make()
                                ->title('Error: Invalid freelancer')
                                ->danger()
                                ->send();
                            return;
                        }

                        if ($record->invitation_id === null) {
                            // Create invitation - use users.id as user_id
                            ProjectInvitation::create([
                                'project_id' => $project->id,
                                'user_id' => $record->id,  // users.id
                                'invited_at' => now(),
                                'is_excluded' => false,
                            ]);
                        } else {
                            // Remove invitation
                            ProjectInvitation::find($record->invitation_id)?->delete();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_invite')
                        ->label('Invite Selected')
                        ->icon('heroicon-o-envelope')
                        ->color('success')
                        ->action(function (Collection $records) use ($project) {
                            $count = 0;
                            foreach ($records as $record) {
                                if ($record->invitation_id === null && !$record->is_excluded) {
                                    // Only save project_id and user_id
                                    ProjectInvitation::create([
                                        'project_id' => $project->id,
                                        'user_id' => $record->id,
                                        'invited_at' => now(),
                                        'is_excluded' => false,
                                    ]);

                                    // Send notification
                                    // $user = User::find($record->id);
                                    // if ($user) {
                                    //     Notification::make()
                                    //         ->title("You've been invited to a project")
                                    //         ->body("You have been invited to: {$project->title}")
                                    //         ->success()
                                    //         ->actions([
                                    //             Action::make('view')
                                    //                 ->button()
                                    //                 ->url(route('filament.freelancer.resources.projects.view', ['record' => $project->slug]))
                                    //                 ->markAsRead(),
                                    //         ])
                                    //         ->sendToDatabase($user);
                                    // }
                
                                    $count++;
                                }
                            }

                            Notification::make()
                                ->title("Invited {$count} freelancer(s)")
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('bulk_remove')
                        ->label('Remove Invitations')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->action(function (Collection $records) {
                            foreach ($records as $record) {
                                if ($record->invitation_id !== null) {
                                    ProjectInvitation::find($record->invitation_id)?->delete();
                                }
                            }

                            Notification::make()
                                ->title('Invitations removed')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->defaultSort('freelancer_name', 'asc')
            ->paginated([10, 25, 50, 100]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('freelancer_name')
                    ->label('Freelancer Name'),

                TextEntry::make('freelancer_email')
                    ->label('Email'),

                TextEntry::make('phone')
                    ->label('Phone'),

                TextEntry::make('rating')
                    ->label('Rating'),

                TextEntry::make('invited_at')
                    ->dateTime('M d, Y H:i')
                    ->placeholder('Not invited'),

                TextEntry::make('viewed_at')
                    ->dateTime('M d, Y H:i')
                    ->placeholder('Not viewed yet'),

                IconEntry::make('is_excluded')
                    ->label('Excluded')
                    ->boolean(),

                TextEntry::make('created_at')
                    ->dateTime(),

                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
