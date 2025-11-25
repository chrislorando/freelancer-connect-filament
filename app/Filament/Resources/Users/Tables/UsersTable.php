<?php

namespace App\Filament\Resources\Users\Tables;

use App\Filament\Tables\Columns\RatingColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    ImageColumn::make('avatar')
                        ->circular()
                        ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name) . '&color=7F9CF5&background=EBF4FF&size=300')
                        ->grow(false),
                    Stack::make([
                        TextColumn::make('name')
                            ->weight(FontWeight::Bold)
                            ->searchable()
                            ->sortable()
                            ->grow(false),
                        RatingColumn::make('rating')
                            ->sortable()
                            ->grow(false),

                    ])
                        ->alignment(Alignment::Start),

                    Stack::make([
                        TextColumn::make('phone')->icon('heroicon-m-phone')->grow(false),
                        TextColumn::make('email')->icon('heroicon-m-envelope')->grow(false),
                    ])->alignment(Alignment::Start),
                    TextColumn::make('role')
                        ->badge()
                        ->sortable(),
                ]),
                // ImageColumn::make('avatar')
                //     ->circular()
                //     ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name) . '&color=7F9CF5&background=EBF4FF&size=300'),
                // TextColumn::make('name')
                //     ->searchable(),
                // TextColumn::make('email')
                //     ->label('Email address')
                //     ->searchable(),

                // TextColumn::make('rating')
                //     ->numeric(1)
                //     ->sortable()
                //     ->toggleable(),
                // \Filament\Tables\Columns\IconColumn::make('is_active')
                //     ->boolean()
                //     ->sortable(),
                // TextColumn::make('email_verified_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
