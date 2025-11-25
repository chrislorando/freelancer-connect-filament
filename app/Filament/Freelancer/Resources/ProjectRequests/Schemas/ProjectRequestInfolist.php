<?php

namespace App\Filament\Freelancer\Resources\ProjectRequests\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make('Description')
                        ->columnSpanFull()
                        ->schema([
                            ImageEntry::make('project.thumbnail')
                                ->hiddenLabel()
                                ->columnSpanFull()
                                ->alignCenter()
                                ->height(400)
                                ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->project->title) . '&color=7F9CF5&background=333333&size=300')
                                ->extraImgAttributes([
                                    'class' => 'rounded-lg shadow-md',
                                    'style' => 'width: 100%; max-height: 400px; object-fit: contain; background-color: #333333;',
                                ]),

                            // Title and Status
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('project.title')
                                        ->size('lg')
                                        ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                        ->hiddenLabel(),
                                ]),

                            // Description
                            TextEntry::make('project.description')
                                ->prose()
                                ->hiddenLabel()
                                ->columnSpanFull()
                                ->visible(fn($record) => filled($record->project->description)),
                        ])
                        ->grow(),

                    Grid::make(1)
                        ->schema([
                            Section::make('Info')->schema([
                                Grid::make(1)
                                    ->schema([
                                        TextEntry::make('project.type.name')
                                            ->label('Type')
                                            ->badge()
                                            ->color(fn($record) => $record->project->type?->color)
                                            ->extraAttributes(function ($record) {
                                                return [
                                                    'style' => "color: {$record->project->type?->color};",
                                                ];
                                            }),

                                        TextEntry::make('project.budget')
                                            ->money('USD')
                                            ->color('success')
                                            ->weight(\Filament\Support\Enums\FontWeight::Bold),

                                        TextEntry::make('project.deadline')
                                            ->date('M d, Y')
                                            ->color(fn($record) => $record->project->deadline < now() ? 'danger' : 'warning'),

                                        TextEntry::make('status')
                                            ->label('Request Status')
                                            ->badge()
                                            ->label('Request Status'),

                                        TextEntry::make('project.status')
                                            ->label('Project Status')
                                            ->badge()

                                    ])

                            ])
                                ->grow(false)
                                ->columns(2),

                            Section::make('Additional Details')
                                ->schema([
                                    Grid::make(1)
                                        ->schema([

                                            TextEntry::make('requested_at')
                                                ->label('Requested At')
                                                ->dateTime('M d, Y H:i')
                                                ->icon('heroicon-o-calendar')
                                                ->color('gray'),

                                            TextEntry::make('notes')
                                                ->label('Your Notes')
                                                ->columnSpanFull()
                                                ->placeholder('No notes')
                                                ->visible(fn($record) => filled($record->notes)),

                                            TextEntry::make('project.created_at')
                                                ->label('Project Posted')
                                                ->dateTime('M d, Y H:i')
                                                ->icon('heroicon-o-calendar')
                                                ->color('gray'),

                                        ])
                                ])
                                ->grow(false)
                                ->columns(2),
                        ])
                        ->grow(false),

                ])->from('md')
                    ->columnSpanFull(),

            ]);
    }
}
