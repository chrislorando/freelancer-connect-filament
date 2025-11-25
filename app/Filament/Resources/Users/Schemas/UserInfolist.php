<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Filament\Infolists\Components\RatingEntry;
use App\Filament\Tables\Columns\RatingColumn;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile')
                    ->afterHeader(fn($record) => $record->role?->name ?? '-')
                    // ->columns(1)
                    ->schema([
                        Grid::make()
                            ->gridContainer()
                            ->columns([
                                '@sm' => 1,
                            ])
                            ->schema([
                                ImageEntry::make('avatar')
                                    ->hiddenLabel()
                                    ->circular()
                                    ->size(100)
                                    ->alignCenter()
                                    ->columnSpanFull()
                                    // ->columnOrder([
                                    //     'default' => 2,
                                    //     '@xl' => 1,
                                    // ])
                                    ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name) . '&color=7F9CF5&background=EBF4FF&size=300'),

                                TextEntry::make('name')
                                    ->hiddenLabel()
                                    ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                    ->size('lg')
                                    ->alignCenter()
                                    ->columnSpanFull()
                                    ->belowContent(function ($record) {
                                        return Schema::between([
                                            '',
                                            RatingEntry::make('rating')
                                                ->hiddenLabel()
                                                ->label('Rating')
                                                ->alignCenter()
                                                ->columnSpanFull(),
                                            ''
                                        ]);
                                    }),

                            ]),

                        Grid::make(1)
                            ->dense()
                            ->gridContainer()
                            ->columns([
                                '@sm' => 1,
                                '@md' => 1,
                                '@lg' => 1,
                            ])
                            ->schema([
                                TextEntry::make('location')
                                    ->inlineLabel()
                                    // ->alignEnd()
                                    ->placeholder('No location'),
                                TextEntry::make('phone')
                                    ->inlineLabel()
                                    // ->alignEnd()
                                    ->placeholder('No phone'),
                                TextEntry::make('email')
                                    ->inlineLabel()
                                    // ->alignEnd()
                                    ->copyable(),
                            ])->grow(false),

                        TextEntry::make('bio')
                            ->columnSpanFull()
                            ->prose()
                            ->hiddenLabel()
                            ->visible(fn($record) => filled($record->bio)),
                    ])
                    ->grow(false),

                Grid::make()
                    ->gridContainer()
                    ->columns([
                        '@md' => 2,
                        '@lg' => 2,
                    ])
                    ->grow()
                    ->schema([
                        Section::make('Freelancer Details')
                            ->columnSpanFull()
                            ->visible(fn($record) => $record->role === \App\Enums\UserRole::FREELANCER)
                            ->columns(2)
                            ->schema([
                                TextEntry::make('hourly_rate')
                                    ->money('USD')
                                    ->label('Hourly Rate'),
                                TextEntry::make('day_rate')
                                    ->money('USD')
                                    ->label('Day Rate'),


                                TextEntry::make('skills')
                                    ->badge()
                                    ->separator(',')
                                    // ->columnSpanFull()
                                    ->label('Skills'),

                                TextEntry::make('capabilities')
                                    ->badge()
                                    ->separator(',')
                                    // ->columnSpanFull()
                                    ->label('Capabilities')
                                    ->formatStateUsing(function ($state) {
                                        if (empty($state)) {
                                            return null;
                                        }

                                        // Ensure $state is always an array
                                        $ids = is_array($state) ? $state : [$state];

                                        $projectTypes = \App\Models\ProjectType::whereIn('id', $ids)
                                            ->pluck('name')
                                            ->toArray();

                                        // Return comma-separated string for badge() with separator()
                                        return implode(',', $projectTypes);
                                    }),
                            ]),

                        Section::make('Links')
                            ->columnSpanFull()
                            ->visible(fn($record) => $record->role === \App\Enums\UserRole::FREELANCER && (!empty($record->social_links) || !empty($record->portfolio_links)))
                            ->columns(1)
                            ->schema([
                                RepeatableEntry::make('social_links')
                                    ->hiddenLabel()
                                    ->contained(false)
                                    ->columns(2)
                                    ->label('Social Links')
                                    ->visible(fn($record) => !empty($record->social_links))
                                    ->schema([
                                        TextEntry::make('platform')
                                            ->icon(Heroicon::Link)
                                            ->hiddenLabel(),
                                        TextEntry::make('url')
                                            ->url(fn($state) => $state)
                                            ->openUrlInNewTab()
                                            ->hiddenLabel(),
                                    ]),
                            ]),
                        // Section::make('Portfolio Links')
                        //     ->columnSpanFull()
                        //     ->visible(fn($record) => $record->role === \App\Enums\UserRole::FREELANCER && (!empty($record->social_links) || !empty($record->portfolio_links)))
                        //     ->columns(1)
                        //     ->schema([
                        //         RepeatableEntry::make('portfolio_links')
                        //             ->hiddenLabel()
                        //             ->contained(false)
                        //             ->columns(2)
                        //             ->label('Portfolio Links')
                        //             ->visible(fn($record) => !empty($record->portfolio_links))
                        //             ->schema([
                        //                 TextEntry::make('title')
                        //                     ->icon(Heroicon::Link)
                        //                     ->hiddenLabel(),
                        //                 TextEntry::make('url')
                        //                     ->url(fn($state) => $state)
                        //                     ->openUrlInNewTab()
                        //                     ->hiddenLabel()
                        //                     ->limit(50),
                        //             ]),
                        //     ]),

                        Section::make('System Information')
                            ->columnSpanFull()
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        IconEntry::make('is_active')
                                            ->label('Status')
                                            ->boolean(),
                                        TextEntry::make('email_verified_at')
                                            ->label('Email Verified')
                                            ->dateTime(),
                                        TextEntry::make('created_at')
                                            ->label('Joined')
                                            ->dateTime(),
                                        TextEntry::make('updated_at')
                                            ->label('Last Updated')
                                            ->dateTime(),

                                    ]),
                            ]),


                    ]),




            ]);
    }
}
