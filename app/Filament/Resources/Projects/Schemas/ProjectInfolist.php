<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Main Info')
                    ->columnSpanFull()
                    ->schema([
                        // Main Info Grid
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('type.name')
                                    ->label('Type')
                                    ->badge()
                                    ->color(fn($record) => $record->type?->color)
                                    ->extraAttributes(function ($record) {
                                        return [
                                            'style' => "color: {$record->type?->color};",
                                        ];
                                    }),

                                TextEntry::make('budget')
                                    ->money('USD')
                                    ->color('success')
                                    ->weight(\Filament\Support\Enums\FontWeight::Bold),

                                TextEntry::make('deadline')
                                    ->date('M d, Y')
                                    ->color(fn($record) => $record->deadline < now() ? 'danger' : 'warning'),

                                IconEntry::make('is_public')
                                    ->label('Visibility')
                                    ->boolean()
                                    ->trueIcon('heroicon-m-globe-alt')
                                    ->falseIcon('heroicon-m-lock-closed')
                                    ->trueColor('success')
                                    ->falseColor('warning'),
                            ]),
                    ]),

                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        // Title and Status
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('title')
                                    ->size('lg')
                                    ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                    ->hiddenLabel()
                                    ->belowContent(fn($record) => $record->slug),

                                TextEntry::make('status')
                                    ->badge()
                                    ->size('lg')
                                    ->alignEnd()
                                    ->hiddenLabel()
                                    ->color(fn($state) => $state->getColor())
                                    ->icon(fn($state) => $state->getIcon()),
                            ]),

                        // Description
                        TextEntry::make('description')
                            ->prose()
                            ->hiddenLabel()
                            ->columnSpanFull()
                            ->visible(fn($record) => filled($record->description)),



                    ]),


                Section::make('Team Info')
                    ->columnSpanFull()
                    ->schema([
                        // Team Info
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('postedBy.name')
                                    ->label('Posted By')
                                    ->icon('heroicon-m-user'),

                                TextEntry::make('assignedTo.name')
                                    ->label('Assigned To')
                                    ->icon('heroicon-m-user-circle')
                                    ->placeholder('Not assigned'),

                                TextEntry::make('assigned_at')
                                    ->label('Assigned At')
                                    ->dateTime('M d, Y')
                                    ->placeholder('-'),

                                TextEntry::make('completed_at')
                                    ->label('Completed At')
                                    ->dateTime('M d, Y')
                                    ->color('success')
                                    ->placeholder('-'),
                            ]),
                    ]),

                Section::make('System Info')
                    ->columnSpanFull()
                    ->schema([
                        // Additional Info
                        Grid::make(2)
                            ->schema([

                                TextEntry::make('created_at')
                                    ->label('Created')
                                    ->dateTime('M d, Y H:i')
                                    ->color('gray'),

                                TextEntry::make('updated_at')
                                    ->label('Updated')
                                    ->dateTime('M d, Y H:i')
                                    ->color('gray'),
                            ]),

                        // Custom Email Message
                        TextEntry::make('custom_email_message')
                            ->label('Custom Email Message')
                            ->prose()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
