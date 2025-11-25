<?php

namespace App\Filament\Freelancer\Resources\Chats\Schemas;

use App\Models\Chat;
use App\Filament\Infolists\Components\ChatBubbleEntry;
use App\Filament\Infolists\Components\ChatInputEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;

class ChatInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1) // Force single column layout
            ->components([
                // Grid: 12 columns for maximum flexibility
                Grid::make(12)
                    ->schema([
                        // LEFT: Project Info (4 columns = 33%)
                        Section::make('Project Information')
                            ->heading(fn(Chat $record): string => $record->project->title)
                            ->columnSpan([
                                'default' => 12,
                                'lg' => 4,
                            ])
                            ->schema([
                                TextEntry::make('project.postedBy.name')
                                    ->label('Posted By')
                                    ->icon('heroicon-o-user'),
                                TextEntry::make('project.assignedTo.name')
                                    ->label('Assigned To')
                                    ->icon('heroicon-o-user-circle'),
                                TextEntry::make('project.status')
                                    ->badge(),
                            ]),

                        // RIGHT: Chat (8 columns = 67%)
                        Section::make('Conversation')
                            ->columnSpan([
                                'default' => 12,
                                'lg' => 8,
                            ])
                            ->schema([
                                ChatBubbleEntry::make('messages')
                                    ->hiddenLabel(),

                                ChatInputEntry::make('messages')
                                    ->hiddenLabel(),
                            ]),
                    ]),
            ]);
    }
}
