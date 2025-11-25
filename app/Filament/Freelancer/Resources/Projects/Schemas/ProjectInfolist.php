<?php

namespace App\Filament\Freelancer\Resources\Projects\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Flex;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextInput;
use Filament\Infolists\Components\Textarea;
use Filament\Infolists\Components\Toggle;
class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Flex::make([
                    Section::make('Description')
                        ->columnSpanFull()
                        ->schema([
                            ImageEntry::make('thumbnail')
                                ->hiddenLabel()
                                ->columnSpanFull()
                                ->alignCenter()
                                ->height(400)
                                ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->title) . '&color=7F9CF5&background=333333&size=300')
                                ->extraImgAttributes([
                                    'class' => 'rounded-lg shadow-md',
                                    'style' => 'width: 100%; max-height: 400px; object-fit: contain; background-color: #333333;',
                                ]),

                            // Title and Status
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('title')
                                        ->size('lg')
                                        ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                        ->hiddenLabel(),
                                ]),

                            // Description
                            TextEntry::make('description')
                                ->prose()
                                ->hiddenLabel()
                                ->columnSpanFull()
                                ->visible(fn($record) => filled($record->description)),
                        ])
                        ->grow(),

                    Grid::make(1)
                        ->schema([
                            Section::make('Info')->schema([
                                Grid::make(1)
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

                                        TextEntry::make('status')
                                            ->badge(),

                                    ])

                            ])
                                ->grow(false)
                                ->columns(2),

                            Section::make('Additional Details')
                                ->schema([
                                    Grid::make(1)
                                        ->schema([

                                            TextEntry::make('requests_count')
                                                ->label('Requested')
                                                ->icon('heroicon-o-users')
                                                ->badge()
                                                ->color('info')
                                                ->default(0)
                                                ->formatStateUsing(fn($record) => $record->requests()->count()),

                                            TextEntry::make('accepted_count')
                                                ->label('Accepted')
                                                ->icon('heroicon-o-users')
                                                ->badge()
                                                ->color('info')
                                                ->default(0)
                                                ->formatStateUsing(fn($record) => $record->requests()->count()),

                                            TextEntry::make('created_at')
                                                ->label('Posted')
                                                ->dateTime('M d, Y H:i')
                                                ->icon('heroicon-o-calendar')
                                                ->color('gray'),

                                            TextEntry::make('updated_at')
                                                ->label('Last Updated')
                                                ->dateTime('M d, Y H:i')
                                                ->icon('heroicon-o-clock')
                                                ->color('gray')
                                                ->visible(fn($record) => $record->created_at != $record->updated_at),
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
